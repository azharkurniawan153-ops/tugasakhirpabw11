<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDestinasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama'        => ['required', 'string', 'max:150'],
            'lokasi'      => ['required', 'string', 'max:150'],
            'deskripsi'   => ['required', 'string', 'min:10'],
            'harga_tiket' => ['required', 'integer', 'min:0'],
            // gambar wajib, maksimal 2 MB (2048 KB)
            'gambar'      => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            // brosur PDF opsional, maksimal 5 MB (5120 KB)
            'brosur'      => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'gambar.required' => 'Gambar destinasi wajib diunggah.',
            'gambar.image'    => 'File gambar harus berupa gambar.',
            'gambar.mimes'    => 'Gambar harus berformat JPG, JPEG, PNG, atau WEBP.',
            'gambar.max'      => 'Ukuran gambar maksimal 2 MB.',
            'gambar.uploaded' => 'Gambar gagal diunggah, periksa ukuran file.',
            'brosur.mimes'    => 'Brosur harus berformat PDF.',
            'brosur.max'      => 'Ukuran brosur maksimal 5 MB.',
            'brosur.uploaded' => 'Brosur gagal diunggah, periksa ukuran file.',
        ];
    }
}
