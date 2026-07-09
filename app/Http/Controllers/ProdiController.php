<?php

namespace App\Http\Controllers;

use App\Models\Prodi;
use App\Models\Jurusan;
use Illuminate\Http\Request;

class ProdiController extends Controller
{
    public function index()
    {
        // ambil data prodi + relasi jurusan
        $prodi = Prodi::with('jurusan')->get();

        return view('admin.prodi.index', compact('prodi'));
    }
      // Menampilkan form tambah data
    public function create()
    {
        // ambil data jurusan untuk dropdown
        $jurusan = Jurusan::all();

        return view('admin.prodi.create', compact('jurusan'));
    }

    // Menyimpan data
    public function store(Request $request)
    {
        $request->validate([
            'nama_prodi' => ['required', 'string', 'max:200'],
            'jurusan_id' => ['required'],
        ], [
            'nama_prodi.required' => 'Nama Prodi wajib diisi',
            'jurusan_id.required' => 'Jurusan wajib dipilih',
        ]);

        Prodi::create([
            'nama_prodi' => $request->nama_prodi,
            'jurusan_id' => $request->jurusan_id,
        ]);


        return redirect()->route('prodi.create')
            ->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id){
        $prodi = Prodi::findOrFail($id);

        // ambil data jurusan untuk dropdown
        $jurusan = Jurusan::all();
        return view('admin.prodi.edit', compact('prodi', 'jurusan'));
    }

    public function update(Request $request, $id){

        $prodi = Prodi::findOrFail($id);

        $validated =$request->validate([
            'nama_prodi' => 'required|string|max:50',
            'jurusan_id' => 'required',
        ], [
            'nama_prodi.required' => 'Nama Prodi wajib diisi',
            'jurusan_id.required' => 'Jurusan wajib dipilih',
        ]);

        //update data
        $prodi->nama_prodi = $validated['nama_prodi'];
        $prodi->jurusan_id = $validated['jurusan_id'];

        $prodi->save();

        return redirect()->route('prodi.edit', $id)
            ->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $prodi = Prodi::findOrFail($id);
        $prodi->delete();
        return redirect()->back()->with('success', 'Data berhasil dihapus');
    }
}