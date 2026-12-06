<?php

namespace App\Http\Requests\Story;

class UpdateRequest extends SaveRequest
{
    public function rules(): array
    {
        return array_replace(parent::rules(), [
            'media' => ['nullable', 'file', 'mimetypes:image/jpeg,image/png,image/webp,video/mp4,video/webm', 'max:20480'],
        ]);
    }
}
