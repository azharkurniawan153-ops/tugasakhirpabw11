<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUlasanRequest;
use App\Http\Requests\UpdateUlasanRequest;
use App\Models\Destinasi;
use App\Models\Ulasan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UlasanController extends Controller
{
    // GET /api/destinasi/{id}/ulasan - semua ulasan sebuah destinasi (publik)
    public function index($id): JsonResponse
    {
        $destinasi = $this->findDestinasi($id);

        return response()->json(
            $destinasi->ulasans()->with('user:id,name')->latest()->get()
        );
    }

    // GET /api/ulasan/{id} - satu ulasan (publik)
    public function show($id): JsonResponse
    {
        return response()->json($this->findUlasan($id)->load('user:id,name'));
    }

    // POST /api/destinasi/{id}/ulasan - tambah ulasan (wajib login)
    public function store(StoreUlasanRequest $request, $id): JsonResponse
    {
        $destinasi = $this->findDestinasi($id);

        // satu pengguna hanya boleh satu ulasan per destinasi -> 409 Conflict
        if (Ulasan::where('destinasi_id', $destinasi->id)
            ->where('user_id', $request->user()->id)->exists()) {
            return response()->json(['message' => 'Anda sudah memberi ulasan pada destinasi ini'], 409);
        }

        $ulasan = $request->user()->ulasans()->create([
            ...$request->validated(),
            'destinasi_id' => $destinasi->id,
        ]);

        return response()->json($ulasan, 201);
    }

    // PATCH /api/ulasan/{id} - ubah ulasan (hanya pemilik)
    public function update(UpdateUlasanRequest $request, $id): JsonResponse
    {
        $ulasan = $this->findOwnedUlasan($request, $id);
        $ulasan->update($request->validated());

        return response()->json($ulasan);
    }

    // DELETE /api/ulasan/{id} - hapus ulasan (hanya pemilik)
    public function destroy(Request $request, $id): JsonResponse
    {
        $this->findOwnedUlasan($request, $id)->delete();

        return response()->json(['message' => 'Ulasan berhasil dihapus']);
    }

    private function findDestinasi($id): Destinasi
    {
        $destinasi = Destinasi::find($id);

        if (! $destinasi) {
            abort(404, 'Destinasi tidak ditemukan');
        }

        return $destinasi;
    }

    private function findUlasan($id): Ulasan
    {
        $ulasan = Ulasan::find($id);

        if (! $ulasan) {
            abort(404, 'Ulasan tidak ditemukan');
        }

        return $ulasan;
    }

    // Hanya pemilik ulasan yang boleh lanjut, selain itu 403
    private function findOwnedUlasan(Request $request, $id): Ulasan
    {
        $ulasan = $this->findUlasan($id);

        if ($ulasan->user_id != $request->user()->id) {
            abort(403, 'Anda tidak memiliki izin untuk mengubah ulasan ini');
        }

        return $ulasan;
    }
}
