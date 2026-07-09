<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MahasiswaApiController extends Controller
{
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => Mahasiswa::all(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim'            => 'required|digits:10|numeric|unique:tbl_mahasiswa,nim',
            'nama_lengkap'   => 'required|string|min:3|max:50',
            'jenis_kelamin'  => 'required|in:Laki-laki,Perempuan',
            'tempat_lahir'   => 'required|string|max:60',
            'tgl_lahir'      => 'required|date|before:today',
            'alamat'         => 'required|string|max:200',
            'email'          => 'required|email|max:50|unique:tbl_mahasiswa,email',
            'no_hp'          => 'required|regex:/^[0-9]{10,12}$/',
            'foto'           => 'nullable|string',
            'jurusan_id'     => 'required|integer',
            'prodi_id'       => 'required|integer',
        ]);

        $mahasiswa = Mahasiswa::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil ditambahkan',
            'data'    => $mahasiswa,
        ], 201);
    }

    public function show($id)
    {
        $mahasiswa = Mahasiswa::find($id);

        if (!$mahasiswa) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $mahasiswa,
        ]);
    }

    public function update(Request $request, $id)
    {
        $mahasiswa = Mahasiswa::find($id);

        if (!$mahasiswa) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan',
            ], 404);
        }

        $validated = $request->validate([
            'nim' => [
                'required',
                'digits:10',
                'numeric',
                Rule::unique('tbl_mahasiswa', 'nim')->ignore($mahasiswa->id),
            ],

            'nama_lengkap'  => 'required|string|min:3|max:50',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tempat_lahir'  => 'required|string|max:60',
            'tgl_lahir'     => 'required|date|before:today',
            'alamat'        => 'required|string|max:200',

            'email' => [
                'required',
                'email',
                'max:50',
                Rule::unique('tbl_mahasiswa', 'email')->ignore($mahasiswa->id),
            ],

            'no_hp'      => 'required|regex:/^[0-9]{10,12}$/',
            'foto'       => 'nullable|string',
            'jurusan_id' => 'required|integer',
            'prodi_id'   => 'required|integer',
        ]);

        $mahasiswa->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil diupdate',
            'data'    => $mahasiswa->fresh(),
        ]);
    }

    public function destroy($id)
    {
        $mahasiswa = Mahasiswa::find($id);

        if (!$mahasiswa) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan',
            ], 404);
        }

        $mahasiswa->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data berhasil dihapus',
        ]);
    }
}