@extends('layouts.layout')

@section('content')

<h1 class="page-title">Tambah Dosen</h1>

<div class="card">
<form action="{{ route('dosen.store') }}" method="POST" onsubmit="notifyAdd('Dosen')">
    @csrf

    <label>NIDN</label>
    <input type="text" name="nidn" required>

    <label>Nama Dosen</label>
    <input type="text" name="nama_dosen" required>

    <br><br>

    <button class="btn btn-primary" type="submit">
        <i class="fa-solid fa-floppy-disk"></i> Simpan
    </button>

    <a href="{{ route('dosen.index') }}" class="btn btn-danger">
        <i class="fa-solid fa-arrow-left"></i> Kembali
    </a>
</form>
</div>

@endsection
