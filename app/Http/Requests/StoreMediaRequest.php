<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => [
                'required',
                'string',
                'max:255',
                'unique:media,title',
            ],

            'creator' => [
                'required',
                'string',
                'max:255',
            ],

            'genre' => [
                'required',
                'string',
                'max:100',
            ],

            'release_year' => [
                'required',
                'integer',
                'between:1900,2100',
            ],

            'type' => [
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

    public function messages(): array
    {
        return [
            'title.required' => 'Judul media wajib diisi.',
            'title.unique' => 'Judul media sudah tersedia.',
            'creator.required' => 'Nama kreator wajib diisi.',
            'genre.required' => 'Genre wajib diisi.',
            'release_year.required' => 'Tahun rilis wajib diisi.',
            'type.required' => 'Jenis media wajib diisi.',
            'type.in' => 'Jenis media tidak valid.',
        ];
    }
}
