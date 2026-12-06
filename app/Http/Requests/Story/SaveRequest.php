<?php

namespace App\Http\Requests\Story;

use Illuminate\Foundation\Http\FormRequest;

class SaveRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'media' => ['required', 'file', 'mimetypes:image/jpeg,image/png,image/webp,video/mp4,video/webm', 'max:20480'],
            'caption' => ['nullable', 'string', 'max:255'],
            'link_url' => ['nullable', 'url', 'max:2048'],
            'active_from' => ['required', 'date'],
            'active_until' => ['required', 'date', 'after_or_equal:active_from'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'media.required' => 'Загрузите изображение или видео для истории.',
            'media.file' => 'Медиафайл не удалось прочитать.',
            'media.mimetypes' => 'Поддерживаются изображения JPEG, PNG, WebP и видео MP4 или WebM.',
            'media.max' => 'Размер файла не должен превышать 20 МБ.',
            'caption.string' => 'Подпись должна быть строкой.',
            'caption.max' => 'Подпись не должна превышать 255 символов.',
            'link_url.url' => 'Введите корректную ссылку.',
            'link_url.max' => 'Ссылка не должна превышать 2048 символов.',
            'active_from.required' => 'Укажите дату начала показа истории.',
            'active_from.date' => 'Укажите корректную дату начала показа.',
            'active_until.required' => 'Укажите дату окончания показа истории.',
            'active_until.date' => 'Укажите корректную дату окончания показа.',
            'active_until.after_or_equal' => 'Дата окончания показа не может быть раньше даты начала.',
            'is_active.boolean' => 'Некорректное значение активности истории.',
        ];
    }
}
