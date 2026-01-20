<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswa';

    public $timestamps = false; // <-- FIX PALING PENTING

    protected $fillable = [
        'nama',
        'nim',
        'jurusan_id',
        'foto'
    ];

    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class, 'jurusan_id');
    }
}
