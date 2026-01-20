@extends('layouts.layout')

@section('content')

<h1 class="page-title">Tambah Jurusan</h1>

<div class="card">
<form action="{{ route('jurusan.store') }}" method="POST" onsubmit="notifyAdd('Jurusan')">
    @csrf

    <label>Nama Jurusan</label>
    <input type="text"
           name="nama_jurusan"
           placeholder="Masukkan nama jurusan"
           required>

    <label>Jenjang Pendidikan</label>
    <select name="jenjang_pendidikan" required>
        <option value="">-- Pilih Jenjang --</option>
        <option value="S1">S1</option>
        <option value="D3">D3</option>
    </select>

    <br><br>

    <button type="submit" class="btn btn-primary">
        <i class="fa-solid fa-floppy-disk"></i> Simpan
    </button>

    <a href="{{ route('jurusan.index') }}" class="btn btn-danger">
        <i class="fa-solid fa-arrow-left"></i> Kembali
    </a>
</form>
</div>

@endsection
