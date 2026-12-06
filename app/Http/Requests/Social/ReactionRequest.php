<?php

namespace App\Http\Requests\Social;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReactionRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'comment_id' => ['required', 'integer', Rule::exists('comment', 'id')->where('is_deleted', false)],
            'reaction_type' => ['required', 'string', Rule::in(['like', 'dislike'])],
        ];
    }

    public function messages(): array
    {
        return [
            'comment_id.required' => 'Не выбран комментарий для реакции.',
            'comment_id.integer' => 'Идентификатор комментария должен быть целым числом.',
            'comment_id.exists' => 'Комментарий не найден или удалён.',
            'reaction_type.required' => 'Выберите тип реакции.',
            'reaction_type.string' => 'Тип реакции должен быть строкой.',
            'reaction_type.in' => 'Выберите реакцию «Нравится» или «Не нравится».',
        ];
    }
}
