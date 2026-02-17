<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MataKuliah extends Model
{
    protected $table = 'matakuliahs'; 
    protected $primaryKey = 'kode_mk'; 
    public $incrementing = false; 
    protected $keyType = 'string'; 
    protected $fillable = ['kode_mk', 'nama_mk', 'sks', 'semester'];

    public function mahasiswas()
    {
        return $this->hasMany(Mahasiswa::class, 'matakuliah_id','id');
    }
}