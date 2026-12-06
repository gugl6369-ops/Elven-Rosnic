<?php

namespace App\Http\Requests\Users;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class ChangeRoleRequest extends FormRequest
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
            'user_id.not_in' => 'Нельзя менять собственную роль.',
            'user_id.exists' => 'Пользователь не найден.',
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator): void {
            if ($validator->errors()->has('user_id')) return;

            $user = User::query()->find($this->input('user_id'));
            if ($user?->is_blocked) {
                $validator->errors()->add('user_id', 'Нельзя менять роль заблокированному пользователю.');
            }
        }];
    }
}
