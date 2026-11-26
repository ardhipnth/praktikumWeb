<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $media = $this->route('media');

        return [
            'title' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('media', 'title')->ignore($media),
            ],

            'creator' => [
                'sometimes',
                'required',
                'string',
                'max:255',
            ],

            'genre' => [
                'sometimes',
                'required',
                'string',
                'max:100',
            ],

            'release_year' => [
                'sometimes',
                'required',
                'integer',
                'between:1900,2100',
            ],

            'type' => [
                'sometimes',
                'required',
                Rule::in([
                    'anime',
                    'manga',
                    'novel',
                    'drama',
                ]),
            ],
        ];
    }
}
