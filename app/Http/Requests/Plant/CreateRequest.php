<?php

namespace App\Http\Requests\Plant;

use Illuminate\Foundation\Http\FormRequest;

class CreateRequest extends FormRequest{

    public function authorize() : bool{
        return true;
    }
    public function rules() : array{
        return [
            'genus_id' => ['required', 'integer', 'exists:genus,id'],
            'name' => ['required', 'string', 'max:50', 'min:3' ],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'height' => ['nullable', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:500' ],
            'watering_frequency' => ['nullable', 'max:50'],
            'temp_max' => ['nullable', 'max:50'],
            'temp_min' => ['nullable', 'max:50'],
            'sunlight' => ['nullable', 'max:50'],
            'collection' => ['nullable', 'max:50'],
            'preparation' => ['nullable', 'max:50'],
            'storage' => ['nullable', 'max:50'],
            'readiness_check' => ['nullable', 'max:50'],
            'drying' => ['nullable', 'max:50'],
            'tag_ids' => ['sometimes', 'array'],
            'tag_ids.*' => ['integer', 'exists:tag,id'],
        ];
    }

    public function messages() : array{
        return [
            'genus_id.required' => 'Выберите род растения.',
            'genus_id.integer' => 'Идентификатор рода должен быть целым числом.',
            'genus_id.exists' => 'Выбранный род не найден.',

            'name.required' => 'Введите название растения.',
            'name.string' => 'Название растения должно быть строкой.',
            'name.min' => 'Название растения должно содержать не менее 3 символов.',
            'name.max' => 'Название растения не должно превышать 50 символов.',

            'image.image' => 'Выберите файл изображения.',
            'image.mimes' => 'Изображение должно быть JPG, PNG или WebP.',
            'image.max' => 'Размер изображения не должен превышать 5 МБ.',

            'height.string' => 'Высота должна быть строкой.',
            'height.max' => 'Высота не должна превышать 50 символов.',

            'description.string' => 'Описание должно быть строкой.',
            'description.max' => 'Описание не должно превышать 500 символов.',

            'watering_frequency.max' => 'Частота полива не должна превышать 50 символов.',
            'temp_max.max' => 'Максимальная температура не должна превышать 50 символов.',
            'temp_min.max' => 'Минимальная температура не должна превышать 50 символов.',
            'sunlight.max' => 'Описание освещения не должно превышать 50 символов.',
            'collection.max' => 'Описание сбора не должно превышать 50 символов.',
            'preparation.max' => 'Описание подготовки не должно превышать 50 символов.',
            'storage.max' => 'Описание хранения не должно превышать 50 символов.',
            'readiness_check.max' => 'Описание проверки готовности не должно превышать 50 символов.',
            'drying.max' => 'Описание сушки не должно превышать 50 символов.',
            'tag_ids.array' => 'Список тегов имеет неверный формат.',
            'tag_ids.*.integer' => 'Идентификатор тега должен быть целым числом.',
            'tag_ids.*.exists' => 'Один из выбранных тегов не найден.',
        ];
    }
}
