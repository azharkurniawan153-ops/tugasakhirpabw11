<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Destinasi extends Model
{
    protected $fillable = [
        'nama',
        'lokasi',
        'deskripsi',
        'harga_tiket',
        'gambar',
        'brosur',
    ];

    // Lokasi file di server tidak dikirim ke client pada respons JSON API
    // (halaman Blade tetap bisa memakai $destinasi->gambar seperti biasa)
    protected $hidden = ['gambar', 'brosur'];

    // Field tambahan di JSON: alamat untuk membuka file
    protected $appends = ['gambar_url', 'brosur_url'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function ulasans(): HasMany
    {
        return $this->hasMany(Ulasan::class);
    }

    protected function gambarUrl(): Attribute
    {
        return Attribute::get(
            fn (): ?string => $this->gambar ? url("/api/destinasi/{$this->id}/gambar") : null
        );
    }

    protected function brosurUrl(): Attribute
    {
        return Attribute::get(
            fn (): ?string => $this->brosur ? url("/api/destinasi/{$this->id}/brosur") : null
        );
    }
}
