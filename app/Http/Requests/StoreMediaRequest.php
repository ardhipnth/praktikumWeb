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
            'file_path' => [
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
            'title.required' => 'Judul media wajib diisi.',
            'title.unique' => 'Judul media sudah tersedia.',
            'creator.required' => 'Nama kreator wajib diisi.',
            'genre.required' => 'Genre wajib diisi.',
            'release_year.required' => 'Tahun rilis wajib diisi.',
            'type.required' => 'Jenis media wajib diisi.',
            'type.in' => 'Jenis media tidak valid.',
            'file_path.image' => 'File harus berupa gambar.',
            'file_path.mimes' => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'file_path.max' => 'Ukuran gambar maksimal 10 MB.',
        ];
    }
}
