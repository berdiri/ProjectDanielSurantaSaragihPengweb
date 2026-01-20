@extends('layouts.layout')

@section('content')

<h1 class="page-title">Edit Matakuliah</h1>

<div class="card">
<form action="{{ route('matakuliah.update', $matakuliah->id) }}" method="POST" onsubmit="notifyUpdate('Matakuliah')">
    @csrf
    @method('PUT')

    <label>Kode Matakuliah</label>
    <input type="text"
           name="kode_matakuliah"
           value="{{ $matakuliah->kode_matakuliah }}"
           required>

    <label>Nama Matakuliah</label>
    <input type="text"
           name="nama_matakuliah"
           value="{{ $matakuliah->nama_matakuliah }}"
           required>

    <label>SKS</label>
    <input type="number"
           name="sks"
           value="{{ $matakuliah->sks }}"
           min="1"
           max="6"
           required>

    <br><br>

    <button class="btn btn-success" type="submit">
        <i class="fa-solid fa-save"></i> Update
    </button>

    <a href="{{ route('matakuliah.index') }}" class="btn btn-danger">
        <i class="fa-solid fa-arrow-left"></i> Kembali
    </a>
</form>
</div>

@endsection
