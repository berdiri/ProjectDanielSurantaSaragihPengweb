<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\Matakuliah;
use App\Models\Dosen;
use App\Models\Jadwal;
use App\Models\Krs;

uses(RefreshDatabase::class);

it('shows relational fields on krs index for mahasiswa', function () {
    $mhs = User::factory()->create(['level' => 'mahasiswa']);

    $mat = Matakuliah::create([
        'kode_matakuliah' => 'MK001',
        'nama_matakuliah' => 'Pemrograman Web',
        'sks' => 3,
    ]);

    $dosen = Dosen::create([
        'nidn' => 'D001',
        'nama_dosen' => 'Dr. Andi',
    ]);

    $jadwal = Jadwal::create([
        'kode_jadwal' => 'J001',
        'id_matakuliah' => $mat->id,
        'id_dosen' => $dosen->id,
        'hari' => 'Senin',
        'jam_mulai' => '09:00',
        'jam_selesai' => '11:00',
        'ruangan' => 'R101',
    ]);

    // create jurusan and mahasiswa record so the dashboard and krs index can show NIM/Nama/Program Studi
    $jur = \App\Models\Jurusan::create([
        'kode_jurusan' => 'J001',
        'nama_jurusan' => 'Teknik Informatika',
        'jenjang_pendidikan' => 'S1',
    ]);

    \App\Models\Mahasiswa::create([
        'nama' => $mhs->name,
        'nim' => 'NIM001',
        'jurusan_id' => $jur->id,
    ]);

    Krs::create([
        'user_id' => $mhs->id,
        'matakuliah_id' => $mat->id,
    ]);

    $this->withSession([
        'logged_in' => true,
        'user_id' => $mhs->id,
        'user_role' => 'mahasiswa',
        'user_name' => $mhs->name,
    ])->get('/krs')
      ->assertStatus(200)
      ->assertSee('MK001')
      ->assertSee('Pemrograman Web')
      ->assertSee('3')
      ->assertSee('Dr. Andi')
      ->assertSee('Senin')
      ->assertSee('09:00')
      ->assertSee('NIM001')
      ->assertSee($mhs->name)
      ->assertSee('Teknik Informatika');
});
