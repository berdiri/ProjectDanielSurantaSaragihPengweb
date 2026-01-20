<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\Matakuliah;

uses(RefreshDatabase::class);

it('redirects guest from dashboard to login', function () {
    $this->get('/dashboard')->assertRedirect('/login');
});

it('prevents logged-in user from accessing login page', function () {
    $user = User::factory()->create();
    $this->withSession([
        'logged_in' => true,
        'user_id' => $user->id,
        'user_role' => $user->level,
    ])->get('/login')->assertRedirect('/dashboard');
});

it('allows admin to access users management', function () {
    $admin = User::factory()->create(['level' => 'admin']);

    $this->withSession([
        'logged_in' => true,
        'user_id' => $admin->id,
        'user_role' => 'admin',
    ])->get('/users')->assertStatus(200);
});

it('prevents mahasiswa from accessing users management', function () {
    $mhs = User::factory()->create(['level' => 'mahasiswa']);

    $this->withSession([
        'logged_in' => true,
        'user_id' => $mhs->id,
        'user_role' => 'mahasiswa',
    ])->get('/users')->assertRedirect('/dashboard');
});

it('allows mahasiswa to create krs', function () {
    $mhs = User::factory()->create(['level' => 'mahasiswa']);
    $mat = Matakuliah::create([
        'kode_matakuliah' => 'MK001',
        'nama_matakuliah' => 'Matakuliah 1',
        'sks' => 3,
    ]);

    $this->withSession([
        'logged_in' => true,
        'user_id' => $mhs->id,
        'user_role' => 'mahasiswa',
    ])->post('/krs', [
        'matakuliah_id' => $mat->id,
    ])->assertRedirect('/krs');

    $this->assertDatabaseHas('krs', [
        'user_id' => $mhs->id,
        'matakuliah_id' => $mat->id,
    ]);
});
