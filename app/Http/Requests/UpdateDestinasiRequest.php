<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDestinasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama'        => ['sometimes', 'required', 'string', 'max:150'],
            'lokasi'      => ['sometimes', 'required', 'string', 'max:150'],
            'deskripsi'   => ['sometimes', 'required', 'string', 'min:10'],
            'harga_tiket' => ['sometimes', 'required', 'integer', 'min:0'],
            // kirim file baru untuk mengganti yang lama
            'gambar'      => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'brosur'      => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
            // kirim hapus_brosur=1 untuk menghapus brosur tanpa menggantinya
            'hapus_brosur' => ['sometimes', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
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
