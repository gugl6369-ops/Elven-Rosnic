<?php

namespace App\Http\Requests\Social;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CommentDeleteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'comment' => ['required', 'integer', Rule::exists('comment', 'id')],
        ];
    }

    public function messages(): array
    {
        return [
            'comment.required' => 'Не выбран комментарий для удаления.',
            'comment.integer' => 'Идентификатор комментария должен быть целым числом.',
            'comment.exists' => 'Комментарий не найден.',
        ];
    }
}
