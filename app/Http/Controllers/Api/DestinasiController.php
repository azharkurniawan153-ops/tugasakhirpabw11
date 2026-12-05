<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDestinasiRequest;
use App\Http\Requests\UpdateDestinasiRequest;
use App\Models\Destinasi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DestinasiController extends Controller
{
    // GET /api/destinasi - semua destinasi (publik)
    public function index(): JsonResponse
    {
        return response()->json(
            Destinasi::withCount('ulasans')->withAvg('ulasans', 'rating')->latest()->get()
        );
    }

    // GET /api/destinasi/{id} - satu destinasi beserta ulasannya (publik)
    public function show($id): JsonResponse
    {
        return response()->json($this->findDestinasi($id, ['ulasans.user:id,name']));
    }

    // POST /api/destinasi - tambah destinasi (wajib login, form-data)
    public function store(StoreDestinasiRequest $request): JsonResponse
    {
        $data = $request->safe()->only(['nama', 'lokasi', 'deskripsi', 'harga_tiket']);

        // simpan file ke storage/app/public/destinasi/...
        $data['gambar'] = $request->file('gambar')->store('destinasi/gambar', 'public');

        if ($request->hasFile('brosur')) {
            $data['brosur'] = $request->file('brosur')->store('destinasi/brosur', 'public');
        }

        // user_id otomatis diisi dengan ID pengguna yang login
        $destinasi = $request->user()->destinasis()->create($data);

        return response()->json($destinasi, 201);
    }

    // PATCH /api/destinasi/{id} - ubah destinasi (hanya pemilik)
    // Jika mengirim file, gunakan POST + field _method=PATCH
    public function update(UpdateDestinasiRequest $request, $id): JsonResponse
    {
        $destinasi = $this->findOwnedDestinasi($request, $id);

        $data = $request->safe()->only(['nama', 'lokasi', 'deskripsi', 'harga_tiket']);

        // Ganti gambar: hapus file lama dari storage
        if ($request->hasFile('gambar')) {
            Storage::disk('public')->delete($destinasi->gambar);
            $data['gambar'] = $request->file('gambar')->store('destinasi/gambar', 'public');
        }

        // Ganti brosur, atau hapus brosur tanpa mengganti
        if ($request->hasFile('brosur')) {
            if ($destinasi->brosur) {
                Storage::disk('public')->delete($destinasi->brosur);
            }
            $data['brosur'] = $request->file('brosur')->store('destinasi/brosur', 'public');
        } elseif ($request->boolean('hapus_brosur') && $destinasi->brosur) {
            Storage::disk('public')->delete($destinasi->brosur);
            $data['brosur'] = null;
        }

        $destinasi->update($data);

        return response()->json($destinasi);
    }

    // DELETE /api/destinasi/{id} - hapus destinasi beserta file-nya (hanya pemilik)
    public function destroy(Request $request, $id): JsonResponse
    {
        $destinasi = $this->findOwnedDestinasi($request, $id);

        Storage::disk('public')->delete(array_filter([$destinasi->gambar, $destinasi->brosur]));

        $destinasi->delete();   // ulasan ikut terhapus (cascadeOnDelete)

        return response()->json(['message' => 'Destinasi berhasil dihapus']);
    }

    // GET /api/destinasi/{id}/gambar - membuka gambar (publik)
    public function gambar($id): StreamedResponse
    {
        return $this->bukaFile($this->findDestinasi($id)->gambar);
    }

    // GET /api/destinasi/{id}/brosur - membuka brosur PDF (publik)
    public function brosur($id): StreamedResponse
    {
        return $this->bukaFile($this->findDestinasi($id)->brosur);
    }

    // Kirim isi file ke client (inline = gambar / PDF langsung tampil)
    private function bukaFile(?string $path): StreamedResponse
    {
        if (! $path || ! Storage::disk('public')->exists($path)) {
            abort(404, 'File tidak ditemukan');
        }

        return Storage::disk('public')->response($path, basename($path), [], 'inline');
    }

    // Mencari destinasi, jika tidak ada kirim 404
    private function findDestinasi($id, array $with = []): Destinasi
    {
        $destinasi = Destinasi::with($with)->find($id);

        if (! $destinasi) {
            abort(404, 'Destinasi tidak ditemukan');
        }

        return $destinasi;
    }

    // Hanya pemilik destinasi yang boleh lanjut, selain itu 403
    private function findOwnedDestinasi(Request $request, $id): Destinasi
    {
        $destinasi = $this->findDestinasi($id);

        if ($destinasi->user_id != $request->user()->id) {
            abort(403, 'Anda tidak memiliki izin untuk mengubah destinasi ini');
        }

        return $destinasi;
    }
}
