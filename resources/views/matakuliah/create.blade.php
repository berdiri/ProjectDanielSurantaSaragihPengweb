@extends('layouts.layout')

@section('content')

<h1 class="page-title">Tambah Matakuliah</h1>

<div class="card">
<form action="{{ route('matakuliah.store') }}" method="POST" onsubmit="notifyAdd('Matakuliah')">
    @csrf

    <label>Kode Matakuliah</label>
    <input type="text" name="kode_matakuliah" required>

    <label>Nama Matakuliah</label>
    <input type="text" name="nama_matakuliah" required>

    <label>SKS</label>
    <input type="number" name="sks" min="1" max="6" required>

    <br><br>

    <button class="btn btn-primary" type="submit">
        <i class="fa-solid fa-floppy-disk"></i> Simpan
    </button>

    <a href="{{ route('matakuliah.index') }}" class="btn btn-danger">
        <i class="fa-solid fa-arrow-left"></i> Kembali
    </a>
</form>
</div>

@endsection
