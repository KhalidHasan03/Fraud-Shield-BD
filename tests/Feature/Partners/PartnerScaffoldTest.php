<?php

declare(strict_types=1);

use App\Modules\Access\Database\Seeders\AccessSeeder;
use App\Modules\Audit\Models\AuditEvent;
use App\Modules\Cases\Models\CaseRecord;
use App\Modules\Cases\Models\CaseReferral;
use App\Modules\Identity\Models\User;
use App\Modules\Organizations\Models\Organization;
use App\Modules\Partners\Contracts\WebhookTransport;
use App\Modules\Partners\Models\IntegrationAuthorization;
use App\Modules\Partners\Models\PartnerClient;
use App\Modules\Partners\Models\PartnerRequest;
use App\Modules\Partners\Models\WebhookDelivery;
use App\Modules\Partners\Services\IntegrationAuthorizationService;
use App\Modules\Partners\Services\PartnerAdapterService;
use App\Modules\Partners\Services\PartnerTokenService;
use App\Modules\Partners\Services\WebhookDispatcher;
use App\Modules\Partners\Services\WebhookSignature;
use App\Modules\Reporting\Models\Report;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;

uses(RefreshDatabase::class);

/**
 * @param  array<string, mixed>  $overrides
 */
function makePartnerClient(array $overrides = []): PartnerClient
{
    return PartnerClient::query()->create(array_merge([
        'name' => 'Test partner',
        'scopes' => ['stats:read'],
        'rate_limit_per_minute' => 120,
        'status' => PartnerClient::STATUS_ACTIVE,
    ], $overrides));
}

function makePartnerOrganization(string $name = 'Test Partner Organization'): Organization
{
    return Organization::query()->create([
        'name' => $name,
        'type' => Organization::TYPE_MFS,
        'status' => Organization::STATUS_VERIFIED,
    ]);
}

function partnerTokenFor(PartnerClient $client): string
{
    return app(PartnerTokenService::class)->issue($client);
}

function forgetPartnerAuth(): void
{
    app('auth')->forgetGuards();
}

/**
 * @return array<string, mixed>
 */
function partnerReportPayload(array $overrides = []): array
{
    return array_merge([
        'incident_type' => 'mobile_money',
        'channel' => 'bkash',
        'occurred_at' => now()->subDay()->toIso8601String(),
        'amount_band' => '5000-20000',
        'numbers' => [
            ['value' => '01712345678', 'relation' => 'fraudster'],
        ],
        'summary' => 'Caller claimed to be from a courier service and requested an advance payment.',
        'external_reference' => 'PARTNER-2026-000123',
        'consent_reference' => 'AGR-2026-014',
    ], $overrides);
}

it('keeps the partner api disabled by default', function (): void {
    config()->set('partners.enabled', false);

    $client = makePartnerClient();
    $token = partnerTokenFor($client);

    $this->withToken($token)
        ->getJson(route('partners.api.stats'))
        ->assertNotFound();
});

it('issues, rotates and revokes hashed partner tokens', function (): void {
    config()->set('partners.enabled', true);

    $client = makePartnerClient(['scopes' => ['stats:read']]);
    $token = partnerTokenFor($client);

    expect($client->fresh()->token_hash)->toBe(hash('sha256', $token))
        ->and($client->fresh()->token_hash)->not->toBe($token);

    $this->withToken($token)->getJson(route('partners.api.stats'))->assertOk();

    $rotated = app(PartnerTokenService::class)->rotate($client);

    forgetPartnerAuth();
    $this->withToken($token)->getJson(route('partners.api.stats'))->assertUnauthorized();

    forgetPartnerAuth();
    $this->withToken($rotated)->getJson(route('partners.api.stats'))->assertOk();

    app(PartnerTokenService::class)->revoke($client);

    forgetPartnerAuth();
    $this->withToken($rotated)->getJson(route('partners.api.stats'))->assertUnauthorized();

    expect($client->fresh()->status)->toBe(PartnerClient::STATUS_REVOKED)
        ->and($client->fresh()->token_hash)->toBeNull();

    expect(AuditEvent::query()->where('actor_type', 'partner')->pluck('action')->all())
        ->toContain('partner.token_issued', 'partner.token_rotated', 'partner.token_revoked');
});

it('requires scopes and audits authenticated partner requests', function (): void {
    config()->set('partners.enabled', true);

    $client = makePartnerClient(['scopes' => ['stats:read']]);
    $token = partnerTokenFor($client);

    $this->withToken($token)->getJson(route('partners.api.stats'))->assertOk();

    $this->withToken($token)
        ->getJson(route('partners.api.reports.show', ['reference' => 'FSB-UNKNOWN']))
        ->assertForbidden();

    forgetPartnerAuth();
    $this->withoutToken();
    $this->getJson(route('partners.api.stats'))->assertUnauthorized();

    expect(PartnerRequest::query()->where('partner_client_id', $client->getKey())->count())->toBe(2)
        ->and(PartnerRequest::query()->where('partner_client_id', $client->getKey())->latest('id')->value('status_code'))->toBe(403);
});

it('suppresses small partner statistics groups', function (): void {
    config()->set('partners.enabled', true);
    config()->set('partners.minimum_group_size', 5);

    $client = makePartnerClient(['scopes' => ['stats:read']]);
    $token = partnerTokenFor($client);

    foreach (range(1, 4) as $index) {
        makeReportRecord([
            'reference' => 'FSB-STATS-SMALL-'.$index,
            'incident_type' => 'mobile_money',
        ]);
    }

    foreach (range(1, 5) as $index) {
        makeReportRecord([
            'reference' => 'FSB-STATS-LARGE-'.$index,
            'incident_type' => 'phone_call',
        ]);
    }

    $response = $this->withToken($token)->getJson(route('partners.api.stats'))->assertOk();

    $groups = collect($response->json('data.incident_types'))->pluck('count', 'incident_type');

    expect($groups->has('mobile_money'))->toBeFalse()
        ->and($groups->get('phone_call'))->toBe(5);
});

it('submits partner reports with idempotency and scoped reads', function (): void {
    config()->set('partners.enabled', true);

    $client = makePartnerClient(['scopes' => ['reports:write', 'reports:read']]);
    $token = partnerTokenFor($client);
    $payload = partnerReportPayload();

    $response = $this->withToken($token)
        ->withHeader('Idempotency-Key', 'report-key-1')
        ->postJson(route('partners.api.reports.store'), $payload)
        ->assertCreated();

    $reference = $response->json('data.reference');

    $report = Report::query()->where('reference', $reference)->firstOrFail();

    expect($report->partner_client_id)->toBe($client->getKey())
        ->and($report->external_reference)->toBe('PARTNER-2026-000123')
        ->and($report->status)->toBe(Report::STATUS_SUBMITTED)
        ->and($report->metadata['source'] ?? null)->toBe('partner');

    $this->withToken($token)
        ->withHeader('Idempotency-Key', 'report-key-1')
        ->postJson(route('partners.api.reports.store'), $payload)
        ->assertCreated()
        ->assertJsonPath('data.reference', $reference);

    expect(Report::query()->where('partner_client_id', $client->getKey())->count())->toBe(1);

    $this->withToken($token)
        ->withHeader('Idempotency-Key', 'report-key-1')
        ->postJson(route('partners.api.reports.store'), partnerReportPayload([
            'summary' => 'A different payload using the same idempotency key should conflict.',
        ]))
        ->assertStatus(409)
        ->assertJsonPath('error.code', 'conflict');

    $this->flushHeaders();
    forgetPartnerAuth();
    $this->withToken($token)
        ->postJson(route('partners.api.reports.store'), partnerReportPayload([
            'external_reference' => 'PARTNER-2026-000124',
        ]))
        ->assertStatus(422)
        ->assertJsonPath('error.code', 'validation_failed');

    $this->withToken($token)
        ->getJson(route('partners.api.reports.show', ['reference' => $reference]))
        ->assertOk()
        ->assertJsonPath('data.reference', $reference);

    $other = makePartnerClient(['name' => 'Other partner', 'scopes' => ['reports:read']]);
    $otherToken = partnerTokenFor($other);

    forgetPartnerAuth();
    $this->withToken($otherToken)
        ->getJson(route('partners.api.reports.show', ['reference' => $reference]))
        ->assertNotFound();
});

it('responds to referrals only within the partner organization', function (): void {
    config()->set('partners.enabled', true);

    $organization = makePartnerOrganization();
    $user = User::factory()->create();

    $case = CaseRecord::query()->create([
        'title' => 'Referral test case',
        'status' => CaseRecord::STATUS_PENDING_PARTNER,
        'priority' => CaseRecord::PRIORITY_NORMAL,
        'opened_by' => $user->getKey(),
        'opened_at' => now(),
    ]);

    $referral = CaseReferral::query()->create([
        'case_id' => $case->getKey(),
        'organization_id' => $organization->getKey(),
        'reference' => 'REF-PARTNER-1',
        'status' => CaseReferral::STATUS_SENT,
        'summary' => 'Please review this account.',
        'sent_at' => now(),
    ]);

    $client = makePartnerClient([
        'organization_id' => $organization->getKey(),
        'scopes' => ['referrals:write', 'cases:read'],
    ]);
    $token = partnerTokenFor($client);

    $this->withToken($token)
        ->withHeader('Idempotency-Key', 'referral-key-1')
        ->postJson(route('partners.api.referrals.respond', ['reference' => $referral->reference]), [
            'status' => 'acknowledged',
            'summary' => 'Received; account review opened under ticket MFS-8891.',
            'external_reference' => 'MFS-8891',
        ])
        ->assertOk()
        ->assertJsonPath('data.status', CaseReferral::STATUS_ACKNOWLEDGED);

    $referral->refresh();

    expect($referral->status)->toBe(CaseReferral::STATUS_ACKNOWLEDGED)
        ->and($referral->external_reference)->toBe('MFS-8891')
        ->and($referral->responded_at)->not->toBeNull();

    $this->withToken($token)
        ->getJson(route('partners.api.cases.show', ['reference' => $case->reference]))
        ->assertOk()
        ->assertJsonPath('data.referral_state', CaseReferral::STATUS_ACKNOWLEDGED);

    $otherOrganization = makePartnerOrganization('Other Partner Organization');
    $other = makePartnerClient([
        'name' => 'Other referral partner',
        'organization_id' => $otherOrganization->getKey(),
        'scopes' => ['referrals:write'],
    ]);
    $otherToken = partnerTokenFor($other);

    forgetPartnerAuth();
    $this->withToken($otherToken)
        ->withHeader('Idempotency-Key', 'referral-key-2')
        ->postJson(route('partners.api.referrals.respond', ['reference' => $referral->reference]), [
            'status' => 'closed',
            'summary' => 'Not our referral.',
        ])
        ->assertNotFound();

    expect(AuditEvent::query()->where('action', 'partner.referral_responded')->where('actor_type', 'partner')->exists())->toBeTrue();
});

it('signs webhook deliveries and verifies timestamps', function (): void {
    config()->set('partners.enabled', true);

    $transport = new class implements WebhookTransport
    {
        /**
         * @var list<array{url: string, headers: array<string, string>, body: string}>
         */
        public array $calls = [];

        public function deliver(string $url, array $headers, string $body): bool
        {
            $this->calls[] = ['url' => $url, 'headers' => $headers, 'body' => $body];

            return true;
        }
    };

    $this->app->instance(WebhookTransport::class, $transport);

    $client = makePartnerClient([
        'scopes' => ['webhooks:manage'],
        'webhook_url' => 'https://partner.example.test/webhook',
        'webhook_secret' => 'test-webhook-secret',
    ]);
    $token = partnerTokenFor($client);

    $this->withToken($token)
        ->postJson(route('partners.api.webhooks.test'))
        ->assertStatus(202)
        ->assertJsonPath('data.status', WebhookDelivery::STATUS_DELIVERED);

    expect($transport->calls)->toHaveCount(1);

    $call = $transport->calls[0];
    $signature = $call['headers']['X-FraudShield-Signature'] ?? null;
    $timestamp = (int) ($call['headers']['X-FraudShield-Timestamp'] ?? 0);
    $signer = app(WebhookSignature::class);

    expect($signer->verify($call['body'], 'test-webhook-secret', $signature, $timestamp))->toBeTrue()
        ->and($signer->verify($call['body'].'tampered', 'test-webhook-secret', $signature, $timestamp))->toBeFalse()
        ->and($signer->verify($call['body'], 'test-webhook-secret', $signature, time() - 301))->toBeFalse();
});

it('keeps mock adapters deterministic and real integrations locked by default', function (): void {
    config()->set('partners.mock_only', true);
    config()->set('partners.real_integrations_enabled', true);

    $adapters = app(PartnerAdapterService::class);
    $first = $adapters->lookup(IntegrationAuthorization::PROVIDER_MFS, ['reference' => 'MOCK-1']);
    $second = $adapters->lookup(IntegrationAuthorization::PROVIDER_MFS, ['reference' => 'MOCK-1']);

    expect($first)->toBe($second)
        ->and($first['mode'])->toBe('mock')
        ->and($first['mock'])->toBeTrue()
        ->and($first['real_authorized'])->toBeFalse();

    config()->set('partners.mock_only', false);

    expect(fn () => $adapters->lookup(IntegrationAuthorization::PROVIDER_BANK, ['reference' => 'MOCK-2']))
        ->toThrow(DomainException::class);

    IntegrationAuthorization::query()->create([
        'provider' => IntegrationAuthorization::PROVIDER_BANK,
        'status' => IntegrationAuthorization::STATUS_AUTHORIZED,
        'authorization_reference' => 'AUTH-BANK-001',
        'reviewed_at' => now(),
    ]);

    expect(app(IntegrationAuthorizationService::class)->allows(IntegrationAuthorization::PROVIDER_BANK))->toBeTrue()
        ->and($adapters->lookup(IntegrationAuthorization::PROVIDER_BANK, ['reference' => 'MOCK-3'])['real_authorized'])->toBeTrue();

    config()->set('partners.real_integrations_enabled', false);

    expect(app(IntegrationAuthorizationService::class)->allows(IntegrationAuthorization::PROVIDER_BANK))->toBeFalse();
});

it('enforces partner rate limits', function (): void {
    config()->set('partners.enabled', true);
    config()->set('partners.rate_limits.reads', 1);
    Cache::flush();

    $client = makePartnerClient(['scopes' => ['stats:read']]);
    $token = partnerTokenFor($client);

    $this->withToken($token)->getJson(route('partners.api.stats'))->assertOk();
    $this->withToken($token)->getJson(route('partners.api.stats'))->assertStatus(429);
});

it('authorizes partner administration through platform permissions', function (): void {
    $this->seed(AccessSeeder::class);

    $admin = User::factory()->create();
    $admin->assignRole('super_admin');

    $partnerManager = User::factory()->create();
    $partnerManager->assignRole('partner_manager');

    $support = User::factory()->create();
    $support->assignRole('support_agent');

    $auditor = User::factory()->create();
    $auditor->assignRole('auditor');

    $client = makePartnerClient();

    expect(Gate::forUser($admin)->allows('create', PartnerClient::class))->toBeTrue()
        ->and(Gate::forUser($partnerManager)->allows('create', PartnerClient::class))->toBeTrue()
        ->and(Gate::forUser($support)->allows('viewAny', PartnerClient::class))->toBeFalse()
        ->and(Gate::forUser($auditor)->allows('viewAny', PartnerClient::class))->toBeTrue()
        ->and(Gate::forUser($auditor)->allows('issueToken', $client))->toBeFalse()
        ->and(Gate::forUser($partnerManager)->allows('issueToken', $client))->toBeTrue();
});

it('renders partner administration pages for authorized staff', function (): void {
    $this->seed(AccessSeeder::class);

    $manager = User::factory()->create();
    $manager->assignRole('partner_manager');

    $client = makePartnerClient(['name' => 'Visible Partner']);

    $this->actingAs($manager)
        ->get('/admin/partner-clients')
        ->assertOk()
        ->assertSee('Visible Partner');

    $this->actingAs($manager)->get('/admin/partner-requests')->assertOk();
    $this->actingAs($manager)->get('/admin/webhook-deliveries')->assertOk();

    $admin = User::factory()->create();
    $admin->assignRole('super_admin');

    $this->actingAs($admin)->get('/admin/integration-authorizations')->assertOk();

    $support = User::factory()->create();
    $support->assignRole('support_agent');

    $this->actingAs($support)->get('/admin/partner-clients')->assertForbidden();

    expect($client->exists)->toBeTrue();
});

it('creates signed webhook delivery records through the dispatcher', function (): void {
    $client = makePartnerClient([
        'webhook_url' => 'https://partner.example.test/webhook',
        'webhook_secret' => 'dispatcher-secret',
    ]);

    $delivery = app(WebhookDispatcher::class)->dispatch($client, 'referral.requested', [
        'reference' => 'REF-1',
    ]);

    expect($delivery)->not->toBeNull()
        ->and($delivery?->status)->toBe(WebhookDelivery::STATUS_DELIVERED)
        ->and($delivery?->attempts)->toBe(1);
});
