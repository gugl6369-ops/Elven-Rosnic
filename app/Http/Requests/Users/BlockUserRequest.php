<?php

namespace App\Http\Requests\Users;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BlockUserRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge(['user_id' => $this->route('user_id')]);
    }

    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'user_id' => ['required', 'integer', 'exists:user,id', Rule::notIn([$this->user()->id])],
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.required' => 'Не выбран пользователь.',
            'user_id.integer' => 'Идентификатор пользователя должен быть целым числом.',
            'user_id.not_in' => 'Нельзя заблокировать собственный аккаунт.',
            'user_id.exists' => 'Пользователь не найден.',
        ];
    }
}
