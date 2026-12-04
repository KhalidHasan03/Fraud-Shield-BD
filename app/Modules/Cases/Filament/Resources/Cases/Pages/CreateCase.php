<?php

declare(strict_types=1);

namespace App\Modules\Cases\Filament\Resources\Cases\Pages;

use App\Modules\Cases\Filament\Resources\Cases\CaseResource;
use App\Modules\Cases\Models\CaseRecord;
use App\Modules\Cases\Services\CaseService;
use App\Modules\Identity\Models\User;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use LogicException;

class CreateCase extends CreateRecord
{
    protected static string $resource = CaseResource::class;

    /**
     * @param  array<string, mixed>  $data
     */
    protected function handleRecordCreation(array $data): Model
    {
        $actor = auth()->user();

        if (! $actor instanceof User) {
            abort(403);
        }

        $case = app(CaseService::class)->open($actor, [
            'title' => (string) $data['title'],
            'summary' => $data['summary'] ?? null,
            'priority' => $data['priority'] ?? CaseRecord::PRIORITY_NORMAL,
            'lead_investigator_id' => isset($data['lead_investigator_id']) ? (int) $data['lead_investigator_id'] : null,
        ]);

        if (! $case instanceof CaseRecord) {
            throw new LogicException('Expected a case record.');
        }

        return $case;
    }
}
