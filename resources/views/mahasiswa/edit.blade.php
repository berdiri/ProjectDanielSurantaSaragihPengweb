@extends('layouts.layout')

@section('content')

<h1 class="page-title">
    <i></i> Edit Mahasiswa
</h1>

<div class="card">
<form action="{{ route('mahasiswa.update', $mahasiswa->id) }}"
      method="POST" enctype="multipart/form-data" onsubmit="notifyUpdate('Mahasiswa')">

    @csrf
    @method('PUT')

    <label>Nama</label>
    <input type="text" name="nama" value="{{ $mahasiswa->nama }}" required>

    <label>NIM</label>
    <input type="text" name="nim" value="{{ $mahasiswa->nim }}" required>

    <label>Jurusan</label>
    <select name="jurusan_id" required>
        @foreach($jurusan as $j)
            <option value="{{ $j->id }}" {{ $j->id == $mahasiswa->jurusan_id ? 'selected' : '' }}>
                {{ $j->nama_jurusan }}
            </option>
        @endforeach
    </select>

    <label>Foto</label>
    <input type="file" name="foto">

    @if ($mahasiswa->foto)
        <img src="{{ asset('uploads/mahasiswa/'.$mahasiswa->foto) }}" 
             width="120" style="margin-top:10px; border-radius:8px;">
    @endif

    <br><br>

    <button class="btn btn-success" type="submit">
        <i class="fa-solid fa-save"></i> Update
    </button>

    <a href="{{ route('mahasiswa.index') }}" class="btn btn-danger">
        <i class="fa-solid fa-arrow-left"></i> Kembali
    </a>
</form>
</div>

@endsection
