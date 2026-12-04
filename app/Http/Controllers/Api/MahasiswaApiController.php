<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MahasiswaApiController extends Controller
{
    public function index()
    {
        $data = Mahasiswa::orderBy('id')->get();

        return response()->json(['status' => true, 'pesan' => 'Daftar data mahasiswa berhasil diambil.', 'jumlah_data' => $data->count(), 'data' => $data]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nim' => ['required', 'string', 'max:20', 'unique:mahasiswas,nim'],
            'nama' => ['required', 'string', 'max:100'],
            'jurusan' => ['required', 'string', 'max:100'],
            'ipk' => ['required', 'numeric', 'between:0,4'],
        ]);
        if ($validator->fails()) {
            return response()->json(['status' => false, 'pesan' => 'Validasi gagal! Periksa kembali data yang dikirim.', 'errors' => $validator->errors()], 422);
        }

        $mahasiswa = Mahasiswa::create($validator->validated());
        return response()->json(['status' => true, 'pesan' => 'Berhasil menambahkan data mahasiswa baru.', 'data' => $mahasiswa], 201);
    }

    public function show(string $id)
    {
        $mahasiswa = Mahasiswa::find($id);
        return $mahasiswa
            ? response()->json(['status' => true, 'pesan' => 'Detail data mahasiswa ditemukan.', 'data' => $mahasiswa])
            : response()->json(['status' => false, 'pesan' => 'Data mahasiswa tidak ditemukan.'], 404);
    }

    public function update(Request $request, string $id)
    {
        $mahasiswa = Mahasiswa::find($id);
        if (! $mahasiswa) {
            return response()->json(['status' => false, 'pesan' => 'Data mahasiswa tidak ditemukan.'], 404);
        }

        $validator = Validator::make($request->all(), [
            'nim' => ['required', 'string', 'max:20', 'unique:mahasiswas,nim,'.$id],
            'nama' => ['required', 'string', 'max:100'],
            'jurusan' => ['required', 'string', 'max:100'],
            'ipk' => ['required', 'numeric', 'between:0,4'],
        ]);
        if ($validator->fails()) {
            return response()->json(['status' => false, 'pesan' => 'Validasi gagal saat memperbarui data.', 'errors' => $validator->errors()], 422);
        }

        $mahasiswa->update($validator->validated());
        return response()->json(['status' => true, 'pesan' => 'Data mahasiswa berhasil diperbarui.', 'data' => $mahasiswa]);
    }

    public function destroy(string $id)
    {
        $mahasiswa = Mahasiswa::find($id);
        if (! $mahasiswa) {
            return response()->json(['status' => false, 'pesan' => 'Data mahasiswa tidak ditemukan.'], 404);
        }

        $mahasiswa->delete();
        return response()->json(['status' => true, 'pesan' => 'Data mahasiswa berhasil dihapus.']);
    }
}
