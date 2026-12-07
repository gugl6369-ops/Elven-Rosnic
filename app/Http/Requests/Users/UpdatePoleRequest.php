<?php

namespace App\Http\Requests\Users;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'plants' => ['sometimes', 'array', 'max:8'],
            'plants.*.id' => ['required', 'integer', 'distinct', 'exists:plant,id'],
            'plants.*.x' => ['required', 'numeric', 'between:0,100'],
            'plants.*.y' => ['required', 'numeric', 'between:0,100'],
            'plants.*.size' => ['nullable', 'numeric', 'between:0.5,2'],
            'plants.*.rotate' => ['nullable', 'numeric', 'between:-180,180'],
            'background' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'plants.required' => 'Добавьте растения на поле.',
            'plants.max' => 'На поле можно разместить не более 8 растений.',
            'plants.*.id.distinct' => 'Одно растение нельзя добавить на поле дважды.',
            'plants.*.x.between' => 'Положение растения по горизонтали должно быть в пределах поля.',
            'plants.*.y.between' => 'Положение растения по вертикали должно быть в пределах поля.',
            'background.image' => 'Фон должен быть изображением.',
            'background.mimes' => 'Фон должен быть в формате JPG, PNG или WebP.',
            'background.max' => 'Размер подготовленного фона не должен превышать 2 МБ.',
        ];
    }
}
