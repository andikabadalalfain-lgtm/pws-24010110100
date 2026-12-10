<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DistrictRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $presence = $this->isMethod('PATCH') ? 'sometimes' : 'required';

        return [
            'city_id' => [
                $presence, 'integer',
                Rule::exists('cities', 'id')->whereNull('deleted_at'),
            ],
            'code' => [
                $presence, 'string', 'max:10',
                Rule::unique('districts', 'code')->ignore($this->route('district')),
            ],
            'name' => [$presence, 'string', 'max:100'],
        ];
    }
}
