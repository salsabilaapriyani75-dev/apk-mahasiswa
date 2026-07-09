<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use Illuminate\Http\Request;

class JurusanController extends Controller
{
    // Menampilkan data
    public function index()
    {
        $jurusan = Jurusan::all();
        return view('admin.jurusan.index', compact('jurusan'));
    }

    // Menampilkan form tambah data
    public function create()
    {
        return view('admin.jurusan.create');
    }

    // Menyimpan data
    public function store(Request $request)
    {
        $request->validate([
            'nama_jurusan' => ['required', 'string', 'max:200'],
        ], [
            'nama_jurusan.required' => 'Nama Jurusan wajib diisi',
        ]);

        Jurusan::create([
            'nama_jurusan' => $request->nama_jurusan,
        ]);

        return redirect()->route('jurusan.create')
            ->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id){
        $jurusan = Jurusan::findOrFail($id);
            return view('admin.jurusan.edit', compact('jurusan'));
    }

    public function update(Request $request, $id){

        $jurusan = Jurusan::findOrFail($id);

        $validated =$request->validate([
            'nama_jurusan' => 'required|string|max:50'
        ]);

        //update satu-satu
        $jurusan->nama_jurusan = $validated['nama_jurusan'];

        $jurusan->save();

        return redirect()->route('jurusan.edit', $id)
            ->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $jurusan = Jurusan::findOrFail($id);
        $jurusan->delete();
        return redirect()->back()->with('success', 'Data berhasil dihapus');
    }
}