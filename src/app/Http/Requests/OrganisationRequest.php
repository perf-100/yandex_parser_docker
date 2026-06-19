<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OrganisationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'yandex_url' => [
                'required',
                'url',
                'regex:/^https:\/\/yandex\.ru\/maps\/org\/[^\/]+\/\d+\/reviews\/?$/i',
                Rule::unique('organisations', 'yandex_url')->where(fn ($query) => $query->where('user_id', $this->user()->id)),
            ],
            'name' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'yandex_url.required' => 'Укажите ссылку',
            'yandex_url.url' => 'Некорректный URL',
            'yandex_url.regex' => 'Нужна ссылка вида https://yandex.ru/maps/org/.../.../reviews',
            'yandex_url.unique' => 'Эта организация уже добавлена',
        ];
    }
}
