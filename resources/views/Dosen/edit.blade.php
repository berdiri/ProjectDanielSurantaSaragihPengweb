@extends('layouts.layout')

@section('content')

<h1 class="page-title">Edit Dosen</h1>

<div class="card">
<form action="{{ route('dosen.update', $dosen->id) }}" method="POST" onsubmit="notifyUpdate('Dosen')">
    @csrf
    @method('PUT')

    <label>NIDN</label>
    <input type="text"
           name="nidn"
           value="{{ $dosen->nidn }}"
           required>

    <label>Nama Dosen</label>
    <input type="text"
           name="nama_dosen"
           value="{{ $dosen->nama_dosen }}"
           required>

    <br><br>

    <button class="btn btn-success" type="submit">
        <i class="fa-solid fa-save"></i> Update
    </button>

    <a href="{{ route('dosen.index') }}" class="btn btn-danger">
        <i class="fa-solid fa-arrow-left"></i> Kembali
    </a>
</form>
</div>

@endsection
