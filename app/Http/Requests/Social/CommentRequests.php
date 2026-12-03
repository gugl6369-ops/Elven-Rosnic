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
            'content.string' => 'Content must be a string.',
            'content.max' => 'Content must not be greater than 255 characters.',
        ];
    }
}
