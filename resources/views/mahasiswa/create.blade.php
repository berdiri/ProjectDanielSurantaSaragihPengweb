@extends('layouts.layout')

@section('content')

<h1 class="page-title">Tambah Mahasiswa
</h1>

<div class="card">
<form action="{{ route('mahasiswa.store') }}" method="POST" enctype="multipart/form-data" onsubmit="notifyAdd('Mahasiswa')">
    @csrf

    <label>Nama</label>
    <input type="text" name="nama" required>

    <label>NIM</label>
    <input type="text" name="nim" required>

    <label>Jurusan</label>
    <select name="jurusan_id" required>
        @foreach($jurusan as $j)
        <option value="{{ $j->id }}">{{ $j->nama_jurusan }}</option>
        @endforeach
    </select>

    <label>Foto</label>
    <input type="file" name="foto">

    <br><br>

    <button class="btn btn-primary" type="submit">
        <i class="fa-solid fa-floppy-disk"></i> Simpan
    </button>

    <a href="{{ route('mahasiswa.index') }}" class="btn btn-danger">
        <i class="fa-solid fa-arrow-left"></i> Kembali
    </a>
</form>
</div>

@endsection
