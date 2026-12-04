<?php

declare(strict_types=1);

namespace App\Modules\Partners\Http\Requests;

final class PartnerReferralResponseRequest extends PartnerFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', 'string', 'in:acknowledged,closed'],
            'summary' => ['required', 'string', 'min:5', 'max:2000'],
            'external_reference' => ['nullable', 'string', 'max:120'],
        ];
    }
}
