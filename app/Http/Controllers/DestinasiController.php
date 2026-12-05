<?php

namespace App\Http\Controllers;

use App\Models\Destinasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DestinasiController extends Controller
{
    /** Aturan validasi (gambar wajib saat create, opsional saat update). */
    private function rules(bool $isCreate): array
    {
        return [
            'nama'        => ['required', 'string', 'max:150'],
            'lokasi'      => ['required', 'string', 'max:150'],
            'deskripsi'   => ['required', 'string', 'min:10'],
            'harga_tiket' => ['required', 'integer', 'min:0'],
            // Validasi jenis & ukuran file: gambar maks 2 MB
            'gambar'      => [$isCreate ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            // Brosur PDF maks 5 MB (opsional)
            'brosur'      => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
        ];
    }

    private function messages(): array
    {
        return [
            'gambar.required' => 'Gambar destinasi wajib diunggah.',
            'gambar.image'    => 'File gambar harus berupa gambar.',
            'gambar.mimes'    => 'Gambar harus berformat JPG, JPEG, PNG, atau WEBP.',
            'gambar.max'      => 'Ukuran gambar maksimal 2 MB.',
            'brosur.mimes'    => 'Brosur harus berformat PDF.',
            'brosur.max'      => 'Ukuran brosur maksimal 5 MB.',
        ];
    }

    public function index(): View
    {
        $destinasis = Destinasi::latest()->paginate(6);

        return view('kelola-destinasi.index', compact('destinasis'));
    }

    public function create(): View
    {
        return view('kelola-destinasi.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules(true), $this->messages());

        $data['gambar'] = $request->file('gambar')->store('destinasi/gambar', 'public');

        if ($request->hasFile('brosur')) {
            $data['brosur'] = $request->file('brosur')->store('destinasi/brosur', 'public');
        }

        Destinasi::create($data);

        return redirect()->route('kelola-destinasi.index')
            ->with('success', 'Destinasi berhasil ditambahkan.');
    }

    public function show(Destinasi $destinasi): View
    {
        return view('kelola-destinasi.show', compact('destinasi'));
    }

    public function edit(Destinasi $destinasi): View
    {
        return view('kelola-destinasi.edit', compact('destinasi'));
    }

    public function update(Request $request, Destinasi $destinasi): RedirectResponse
    {
        $data = $request->validate($this->rules(false), $this->messages());

        // Ganti gambar: hapus file lama dari storage
        if ($request->hasFile('gambar')) {
            Storage::disk('public')->delete($destinasi->gambar);
            $data['gambar'] = $request->file('gambar')->store('destinasi/gambar', 'public');
        } else {
            unset($data['gambar']);
        }

        // Ganti brosur: hapus file lama dari storage
        if ($request->hasFile('brosur')) {
            if ($destinasi->brosur) {
                Storage::disk('public')->delete($destinasi->brosur);
            }
            $data['brosur'] = $request->file('brosur')->store('destinasi/brosur', 'public');
        } else {
            unset($data['brosur']);
        }

        // Opsi hapus brosur tanpa menggantinya
        if ($request->boolean('hapus_brosur') && ! $request->hasFile('brosur') && $destinasi->brosur) {
            Storage::disk('public')->delete($destinasi->brosur);
            $data['brosur'] = null;
        }

        $destinasi->update($data);

        return redirect()->route('kelola-destinasi.index')
            ->with('success', 'Destinasi berhasil diperbarui.');
    }

    public function destroy(Destinasi $destinasi): RedirectResponse
    {
        // Hapus file dari storage lalu hapus record
        Storage::disk('public')->delete(array_filter([$destinasi->gambar, $destinasi->brosur]));

        $destinasi->delete();

        return redirect()->route('kelola-destinasi.index')
            ->with('success', 'Destinasi dan file terkait berhasil dihapus.');
    }
}
