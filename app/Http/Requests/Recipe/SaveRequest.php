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
            'image' => ['nullable', 'image', 'max:5120'],
            'ingredients' => ['nullable', 'array'],
            'ingredients.*.name' => ['required_with:ingredients', 'string', 'max:255'],
            'ingredients.*.amount' => ['required_with:ingredients', 'string', 'max:100'],
            'plant_ids' => ['sometimes', 'array'],
            'plant_ids.*' => ['integer', 'exists:plant,id'],
            'tag_ids' => ['sometimes', 'array'],
            'tag_ids.*' => ['integer', 'exists:tag,id'],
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
            'tag_ids.array' => 'Список тегов имеет неверный формат.',
            'tag_ids.*.integer' => 'Идентификатор тега должен быть целым числом.',
            'tag_ids.*.exists' => 'Один из выбранных тегов не найден.',
            'image.image' => 'Файл должен быть изображением.',
            'image.max' => 'Размер изображения не должен превышать 5 МБ.',
            'ingredients.array' => 'Ингредиенты имеют неверный формат.',
            'ingredients.*.name.required_with' => 'Укажите название каждого ингредиента.',
            'ingredients.*.amount.required_with' => 'Укажите количество каждого ингредиента.',
        ];
    }
}
