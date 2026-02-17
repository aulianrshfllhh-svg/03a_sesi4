<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    // Nama tabel sesuai migration
    protected $table = 'mahasiswas'; 

    // WAJIB: Set nim sebagai primary key
    protected $primaryKey = 'nim'; 

    // WAJIB: Beritahu Laravel bahwa primary key bukan angka auto-increment 
    public $incrementing = false; 

    // WAJIB: Tipe data primary key adalah string 
    protected $keyType = 'string'; 

    // Kolom yang boleh diisi (Sudah diperbaiki typonya)
    protected $fillable = ['nim', 'nama', 'kelas', 'matakuliah_id'];

    // Relasi menggunakan kode_mk sebagai penghubung
    public function matakuliah()
    {
        // Parameter: (ModelTujuan, Foreign_Key_Di_Tabel_Ini, Owner_Key_Di_Tabel_MK)
        return $this->belongsTo(Matakuliah::class, 'matakuliah_id', 'id');
    }
}