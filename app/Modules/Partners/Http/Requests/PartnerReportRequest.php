<?php

declare(strict_types=1);

namespace App\Modules\Partners\Http\Requests;

use App\Modules\Reporting\Models\Report;
use Illuminate\Validation\Rule;

final class PartnerReportRequest extends PartnerFormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'incident_type' => ['required', 'string', Rule::in(array_keys(Report::incidentTypes()))],
            'channel' => ['nullable', 'string', 'max:40'],
            'occurred_at' => ['nullable', 'date', 'before_or_equal:now'],
            'amount_band' => ['nullable', 'string', 'max:40'],
            'numbers' => ['required', 'array', 'min:1', 'max:10'],
            'numbers.*.value' => ['required', 'string', 'max:32'],
            'numbers.*.relation' => ['required', 'string', 'in:fraudster,suspect,victim,witness'],
            'summary' => ['required', 'string', 'min:20', 'max:5000'],
            'external_reference' => ['required', 'string', 'max:120'],
            'consent_reference' => ['required', 'string', 'max:120'],
            'division_id' => ['nullable', 'integer', 'exists:divisions,id'],
            'district_id' => ['nullable', 'integer', 'exists:districts,id'],
        ];
    }
}
