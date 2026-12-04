<?php

declare(strict_types=1);

namespace App\Modules\Partners\Http\Requests;

use App\Modules\Partners\Http\PartnerResponse;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

abstract class PartnerFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function failedValidation(Validator $validator): void
    {
        $details = [];

        foreach ($validator->errors()->messages() as $field => $messages) {
            $details[] = [
                'field' => $field,
                'issue' => (string) ($messages[0] ?? 'invalid'),
            ];
        }

        throw new HttpResponseException(
            PartnerResponse::error('validation_failed', 'The given data was invalid.', 422, $details),
        );
    }
}
