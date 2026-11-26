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
        $isPatch = $this->isMethod('PATCH');
        $routeParam = $this->route('medium') ?? $this->route('media');
        $mediaId = is_object($routeParam) ? $routeParam->id : $routeParam;
        
        $titleUniqueRule = Rule::unique('media', 'title');
        if ($mediaId) {
            $titleUniqueRule = $titleUniqueRule->ignore($mediaId);
        }

        return [
            'title' => [
                $isPatch ? 'sometimes' : 'required',
                'string',
                'max:255',
                $titleUniqueRule,
            ],
            'type' => [
                $isPatch ? 'sometimes' : 'required',
                'string',
                Rule::in(['anime', 'manga', 'light_novel', 'drama']),
            ],
            'genre' => [
                $isPatch ? 'sometimes' : 'required',
                'string',
                'max:255',
            ],
            'release_year' => [
                $isPatch ? 'sometimes' : 'required',
                'integer',
                'min:1900',
                'max:2100',
            ],
            'total_units' => [
                'nullable',
                'integer',
                'min:1',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul media wajib diisi.',
            'title.unique' => 'Judul media sudah terdaftar.',
            'type.required' => 'Jenis media wajib diisi.',
            'type.in' => 'Jenis media harus salah satu dari: anime, manga, light_novel, drama.',
            'genre.required' => 'Genre media wajib diisi.',
            'release_year.required' => 'Tahun rilis wajib diisi.',
            'release_year.integer' => 'Tahun rilis harus berupa angka.',
        ];
    }
}