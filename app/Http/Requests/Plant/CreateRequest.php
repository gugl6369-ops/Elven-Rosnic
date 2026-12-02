<?php

namespace App\Http\Requests\Plant;

use Illuminate\Foundation\Http\FormRequest;

class CreateRequest extends FormRequest{

    public function authorize() : bool{
        return true;
    }
    public function rules() : array{
        return [
            'genus_id' => ['required', 'integer'],
            'name' => ['required', 'string', 'max:50', 'min:3' ],
            'image_url' => ['nullable', 'string'],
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
        ];
    }

    public function messages() : array{
        return [
            'genus_id.required' => 'Genus id is required.',
            'genus_id.integer' => 'Genus id must be an integer.',

            'name.required' => 'Name is required.',
            'name.string' => 'Name must be a string.',
            'name.min' => 'Name must be at least 3 characters.',
            'name.max' => 'Name must not be greater than 50 characters.',

            'image_url.string' => 'Image url must be a string.',

            'height.string' => 'Height must be a string.',
            'height.max' => 'Height must not be greater than 50 characters.',

            'description.string' => 'Description must be a string.',
            'description.max' => 'Description must not be greater than 500 characters.',

            'watering_frequency.max' => 'Watering frequency must not be greater than 50 characters.',
            'temp_max.max' => 'Temp max must not be greater than 50 characters.',
            'temp_min.max' => 'Temp min must not be greater than 50 characters.',
            'sunlight.max' => 'Sunlight must not be greater than 50 characters.',
            'collection.max' => 'Collection must not be greater than 50 characters.',
            'preparation.max' => 'Preparation must not be greater than 50 characters.',
            'storage.max' => 'Storage must not be greater than 50 characters.',
            'readiness_check.max' => 'Readiness check must not be greater than 50 characters.',
            'drying.max' => 'Drying must not be greater than 50 characters.',
        ];
    }
}
