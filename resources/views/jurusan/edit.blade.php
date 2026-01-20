@extends('layouts.layout')

@section('content')

<h1 class="page-title">Edit Jurusan</h1>

<div class="card">
<form action="{{ route('jurusan.update', $jurusan->id) }}" method="POST" onsubmit="notifyUpdate('Jurusan')">
    @csrf
    @method('PUT')

    <label>Nama Jurusan</label>
    <input type="text"
           name="nama_jurusan"
           value="{{ $jurusan->nama_jurusan }}"
           required>

    <label>Jenjang Pendidikan</label>
    <select name="jenjang_pendidikan" required>
        <option value="S1" {{ $jurusan->jenjang_pendidikan == 'S1' ? 'selected' : '' }}>S1</option>
        <option value="D3" {{ $jurusan->jenjang_pendidikan == 'D3' ? 'selected' : '' }}>D3</option>
    </select>

    <br><br>

    <button type="submit" class="btn btn-success">
        <i class="fa-solid fa-save"></i> Update
    </button>

    <a href="{{ route('jurusan.index') }}" class="btn btn-danger">
        <i class="fa-solid fa-arrow-left"></i> Kembali
    </a>
</form>
</div>

@endsection
