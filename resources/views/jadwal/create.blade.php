@extends('layouts.layout')

@section('content')

<h1 class="page-title">Tambah Jadwal</h1>

<div class="card">
@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('jadwal.store') }}" method="POST" onsubmit="notifyAdd('Jadwal')">
@csrf

<label>Kode Jadwal</label>
<input type="text" name="kode_jadwal" value="{{ old('kode_jadwal') }}" required>

<label>Matakuliah</label>
<select name="id_matakuliah" required>
    <option value="">-- Pilih Matakuliah --</option>
    @foreach($matakuliah as $mk)
        <option value="{{ $mk->id }}" {{ old('id_matakuliah') == $mk->id ? 'selected' : '' }}>
            {{ $mk->kode_matakuliah }} - {{ $mk->nama_matakuliah }}
        </option>
    @endforeach
</select>

<label>Dosen</label>
<select name="id_dosen" required>
    <option value="">-- Pilih Dosen --</option>
    @foreach($dosen as $ds)
        <option value="{{ $ds->id }}" {{ old('id_dosen') == $ds->id ? 'selected' : '' }}>
            {{ $ds->nidn }} - {{ $ds->nama_dosen }}
        </option>
    @endforeach
</select>

<label>Hari</label>
<select name="hari" required>
    <option value="">-- Pilih Hari --</option>
    @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'] as $h)
        <option value="{{ $h }}" {{ old('hari') == $h ? 'selected' : '' }}>
            {{ $h }}
        </option>
    @endforeach
</select>

<label>Jam Mulai</label>
<input type="time" name="jam_mulai" value="{{ old('jam_mulai') }}" required>

<label>Jam Selesai</label>
<input type="time" name="jam_selesai" value="{{ old('jam_selesai') }}" required>

<label>Ruangan</label>
<input type="text" name="ruangan" value="{{ old('ruangan') }}" required>

<br><br>

<button class="btn btn-primary" type="submit">
    <i class="fa-solid fa-floppy-disk"></i> Simpan
</button>

<a href="{{ route('jadwal.index') }}" class="btn btn-danger">
    <i class="fa-solid fa-arrow-left"></i> Kembali
</a>

</form>
</div>

@endsection
