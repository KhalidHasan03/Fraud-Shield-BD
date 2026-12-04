<?php

declare(strict_types=1);

namespace App\Modules\Privacy\Filament\Resources\PrivacyRequests\Pages;

use App\Modules\Audit\Services\AuditLogger;
use App\Modules\Privacy\Filament\Resources\PrivacyRequests\PrivacyRequestResource;
use App\Modules\Privacy\Models\PrivacyRequest;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;
use LogicException;

class EditPrivacyRequest extends EditRecord
{
    protected static string $resource = PrivacyRequestResource::class;

    /**
     * @var array<string, mixed>
     */
    private array $before = [];

    protected function beforeSave(): void
    {
        $request = $this->privacyRequest();

        $this->before = [
            'status' => $request->status,
        ];
    }

    protected function afterSave(): void
    {
        $request = $this->privacyRequest()->refresh();

        app(AuditLogger::class)->record('privacy.request_updated', $request, $this->before, [
            'status' => $request->status,
        ]);
    }

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
        ];
    }

    private function privacyRequest(): PrivacyRequest
    {
        $record = $this->getRecord();

        if (! $record instanceof PrivacyRequest) {
            throw new LogicException('Expected a privacy request record.');
        }

        return $record;
    }
}
