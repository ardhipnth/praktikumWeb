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
            'file_path' => [
                'sometimes',
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:10240',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'title.unique' => 'Judul media sudah digunakan.',
            'type.in' => 'Jenis media tidak valid.',
            'file_path.image' => 'File harus berupa gambar.',
            'file_path.mimes' => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'file_path.max' => 'Ukuran gambar maksimal 10 MB.',
        ];
    }
}
