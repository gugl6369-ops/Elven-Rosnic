<?php

namespace App\Http\Requests\Plant;

use Illuminate\Foundation\Http\FormRequest;

class DeleteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'plant' => ['required', 'integer', 'exists:plant,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'plant.required' => 'Не выбрано растение для удаления.',
            'plant.integer' => 'Идентификатор растения должен быть целым числом.',
            'plant.exists' => 'Растение не найдено.',
        ];
    }
}
