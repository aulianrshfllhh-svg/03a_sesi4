<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use App\Models\Matakuliah; // WAJIB: Tambahkan ini agar Matakuliah terbaca

class MahasiswaController extends Controller
{
    public function index()
    {
        // Menggunakan with('matakuliah') agar relasi terbaca efisien
        $mahasiswas = Mahasiswa::with('matakuliah')->get(); 
        return view('mahasiswa.index', compact('mahasiswas'));
    }

    public function create()
    {
        // Mengambil semua data mata kuliah untuk dropdown di form
        $data_mk = Matakuliah::all(); 
        return view('mahasiswa.create', compact('data_mk')); 
    }

    public function store(Request $request)
    {
        $request->validate([
            'nim' => 'required|unique:mahasiswas,nim',
            'nama' => 'required',
            'kelas' => 'required',
            'matakuliah_id' => 'required|exists:matakuliahs,id', // Validasi Foreign Key
        ]);

    
        $data = $request->all();

        Mahasiswa::create($data);
        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    public function edit($nim)
    {
        $mahasiswa = Mahasiswa::findOrFail($nim);
        $data_mk = Matakuliah::all(); // Tambahkan ini agar di form edit bisa ganti Mata Kuliah
        return view('mahasiswa.edit', compact('mahasiswa', 'data_mk'));
    }
    
    public function update(Request $request, $nim)
    {
        $request->validate([
            'nim' => 'required',
            'nama' => 'required',
            'kelas' => 'required',
            'matakuliah_id' => 'required|exists:matakuliahs,id',
        ]);

        $mahasiswa = Mahasiswa::findOrFail($nim);
        $mahasiswa->update($request->all());
        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil diperbarui.');               
    }

    public function destroy($nim)
    {
        $mahasiswa = Mahasiswa::findOrFail($nim);
        $mahasiswa->delete();
        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil dihapus.');                
    }
}