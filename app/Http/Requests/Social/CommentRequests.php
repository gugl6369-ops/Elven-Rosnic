<?php
namespace App\Http\Requests\Social;


use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CommentRequests extends FormRequest{
    public function authorize() : bool{
        return true;
    }

    public function rules() : array{

        $table = $this->input('entity_type') === 'recipe'
            ? 'recipe'
            : 'plant';

        return [
            'entity_type' => ['required', 'string', Rule::in(['plant', 'recipe'])],
            'entity_id' => ['required', 'integer', Rule::exists($table, 'id')],
            'content' => ['required', 'string', 'min:3', 'max:255'],
        ];
    }

    public function messages() : array{
        return [
            'entity_type.required' => 'Выберите тип объекта для комментария.',
            'entity_type.string' => 'Тип объекта должен быть строкой.',
            'entity_type.in' => 'Можно оставить комментарий только к растению или рецепту.',
            'entity_id.required' => 'Не выбран объект для комментария.',
            'entity_id.integer' => 'Идентификатор объекта должен быть целым числом.',
            'entity_id.exists' => 'Выбранный объект не найден.',
            'content.required' => 'Введите текст комментария.',
            'content.string' => 'Текст комментария должен быть строкой.',
            'content.min' => 'Комментарий должен содержать не менее 3 символов.',
            'content.max' => 'Комментарий не должен превышать 255 символов.',
        ];
    }
}
