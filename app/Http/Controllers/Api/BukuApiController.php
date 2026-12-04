<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

// Pertemuan 15: CRUD katalog buku. Tugas P16: tangani error simpan dan PATCH sebagian.
class BukuApiController extends Controller
{
    public function index()
    {
        $bukus = Buku::orderBy('id')->get();

        return response()->json([
            'status' => true,
            'pesan' => 'Daftar buku berhasil diambil.',
            'jumlah_data' => $bukus->count(),
            'data' => $bukus,
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kode_buku' => ['required', 'string', 'max:255', 'unique:bukus,kode_buku'],
            'judul_buku' => ['required', 'string', 'max:255'],
            'penulis' => ['required', 'string', 'max:255'],
            'stok' => ['required', 'integer'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'pesan' => 'Validasi gagal. Periksa kembali data buku.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();
        try {
            if ($data['stok'] < 0) {
                throw new \InvalidArgumentException('Stok buku tidak boleh negatif.');
            }

            $buku = Buku::create($data);
        } catch (\InvalidArgumentException $e) {
            Log::warning('Input stok buku ditolak.', ['stok' => $data['stok']]);

            return response()->json([
                'status' => false,
                'pesan' => 'Validasi gagal. Periksa kembali data buku.',
                'errors' => ['stok' => [$e->getMessage()]],
            ], 422);
        } catch (\Throwable $e) {
            Log::error('Gagal menyimpan buku melalui API.', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);

            return response()->json([
                'status' => false,
                'pesan' => 'Buku gagal disimpan karena terjadi kesalahan server.',
            ], 500);
        }

        return response()->json(['status' => true, 'pesan' => 'Buku berhasil ditambahkan.', 'data' => $buku], 201);
    }

    public function show(string $id)
    {
        $buku = Buku::find($id);
        if (! $buku) {
            return $this->notFound();
        }

        return response()->json(['status' => true, 'pesan' => 'Detail buku ditemukan.', 'data' => $buku], 200);
    }

    public function update(Request $request, string $id)
    {
        $buku = Buku::find($id);
        if (! $buku) {
            return $this->notFound();
        }

        // Tugas P16: PATCH menerima subset field; PUT tetap meminta semua field.
        $required = $request->isMethod('PATCH') ? ['sometimes', 'required'] : ['required'];
        $validator = Validator::make($request->all(), [
            'kode_buku' => [...$required, 'string', 'max:255', 'unique:bukus,kode_buku,'.$buku->id],
            'judul_buku' => [...$required, 'string', 'max:255'],
            'penulis' => [...$required, 'string', 'max:255'],
            'stok' => [...$required, 'integer'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'pesan' => 'Validasi gagal. Periksa kembali data buku.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();
        if ($data === []) {
            return response()->json([
                'status' => false,
                'pesan' => 'Kirim minimal satu atribut buku untuk diperbarui.',
            ], 422);
        }

        if (isset($data['stok']) && $data['stok'] < 0) {
            return response()->json([
                'status' => false,
                'pesan' => 'Validasi gagal. Periksa kembali data buku.',
                'errors' => ['stok' => ['Stok buku tidak boleh negatif.']],
            ], 422);
        }

        $buku->update($data);

        return response()->json(['status' => true, 'pesan' => 'Buku berhasil diperbarui.', 'data' => $buku], 200);
    }

    public function destroy(string $id)
    {
        $buku = Buku::find($id);
        if (! $buku) {
            return $this->notFound();
        }

        $buku->delete();

        return response()->json(['status' => true, 'pesan' => 'Buku berhasil dihapus.'], 200);
    }

    private function notFound()
    {
        return response()->json(['status' => false, 'pesan' => 'Buku tidak ditemukan.'], 404);
    }
}
