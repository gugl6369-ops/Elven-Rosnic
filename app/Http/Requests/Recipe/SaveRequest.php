<?php

namespace App\Http\Requests\Recipe;

use Illuminate\Foundation\Http\FormRequest;

class SaveRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'additional' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
            'advice' => ['nullable', 'string', 'max:255'],
            'recipe' => ['required', 'string', 'max:1500'],
            'healthy' => ['required', 'string', 'max:500'],
            'plant_ids' => ['sometimes', 'array'],
            'plant_ids.*' => ['integer', 'exists:plant,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Введите название рецепта.',
            'name.string' => 'Название рецепта должно быть строкой.',
            'name.max' => 'Название рецепта не должно превышать 255 символов.',
            'additional.string' => 'Краткая подпись должна быть строкой.',
            'additional.max' => 'Краткая подпись не должна превышать 255 символов.',
            'description.string' => 'Описание должно быть строкой.',
            'description.max' => 'Описание не должно превышать 255 символов.',
            'advice.string' => 'Совет должен быть строкой.',
            'advice.max' => 'Совет не должен превышать 255 символов.',
            'recipe.required' => 'Введите способ приготовления.',
            'recipe.string' => 'Способ приготовления должен быть строкой.',
            'recipe.max' => 'Способ приготовления не должен превышать 1500 символов.',
            'healthy.required' => 'Введите описание пользы.',
            'healthy.string' => 'Описание пользы должно быть строкой.',
            'healthy.max' => 'Описание пользы не должно превышать 500 символов.',
            'plant_ids.array' => 'Список растений имеет неверный формат.',
            'plant_ids.*.integer' => 'Идентификатор растения должен быть целым числом.',
            'plant_ids.*.exists' => 'Одно из выбранных растений не найдено.',
        ];
    }
}
