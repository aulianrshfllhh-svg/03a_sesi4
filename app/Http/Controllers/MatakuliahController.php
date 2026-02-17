<?php

namespace App\Http\Controllers;

use App\Models\Matakuliah;
use Illuminate\Http\Request;

class MatakuliahController extends Controller
{
    public function index() {
        $matakuliah = Matakuliah::all();
        return view('matakuliah.index', compact('matakuliah'));
    }
    
    public function create() {
        return view('matakuliah.create');
    }

    public function store(Request $request) {
        $request->validate([
            'kode_mk' => 'required|unique:matakuliahs',
            'nama_mk' => 'required',
            'sks' => 'required|integer|between:1,6',
            'semester' => 'required'
        ]);
        Matakuliah::create($request->all());
        return redirect()->route('matakuliah.index')->with('success', 'Data Berhasil Ditambah');
    }

    public function edit($id) {
        $mk = Matakuliah::findOrFail($id);
        return view('matakuliah.edit', compact('mk'));
    }

    public function update(Request $request, $id) {
        $mk = Matakuliah::findOrFail($id);
        $mk->update($request->all());
        return redirect()->route('matakuliah.index');
    }

    public function destroy($id) {
        Matakuliah::findOrFail($id)->delete();
        return redirect()->route('matakuliah.index');
    }

    // Fungsi khusus untuk menampilkan siapa saja mahasiswa yang mengambil MK tersebut
    public function show($id) {
        $mk = Matakuliah::with('mahasiswas')->findOrFail($id);
        return view('matakuliah.show', compact('mk'));
    }
}