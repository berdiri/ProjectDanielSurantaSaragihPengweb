@extends('layouts.layout')

@section('content')

<h1 class="page-title">Edit Jadwal</h1>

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

<form action="{{ route('jadwal.update', $jadwal->id) }}" method="POST" onsubmit="notifyUpdate('Jadwal')">
    @csrf
    @method('PUT')

    <label>Kode Jadwal</label>
    <input type="text" name="kode_jadwal" value="{{ old('kode_jadwal', $jadwal->kode_jadwal) }}" required>

    <label>Matakuliah</label>
    <select name="id_matakuliah" required>
        @foreach($matakuliah as $mk)
            <option value="{{ $mk->id }}" {{ old('id_matakuliah', $jadwal->id_matakuliah) == $mk->id ? 'selected' : '' }}>
                {{ $mk->kode_matakuliah }} - {{ $mk->nama_matakuliah }}
            </option>
        @endforeach
    </select>

    <label>Dosen</label>
    <select name="id_dosen" required>
        @foreach($dosen as $ds)
            <option value="{{ $ds->id }}" {{ old('id_dosen', $jadwal->id_dosen) == $ds->id ? 'selected' : '' }}>
                {{ $ds->nidn }} - {{ $ds->nama_dosen }}
            </option>
        @endforeach
    </select>

    <label>Hari</label>
    <select name="hari" required>
        @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'] as $h)
            <option value="{{ $h }}" {{ old('hari', $jadwal->hari) == $h ? 'selected' : '' }}>
                {{ $h }}
            </option>
        @endforeach
    </select>

    <label>Jam Mulai</label>
    <input type="time" name="jam_mulai" value="{{ old('jam_mulai', \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i')) }}" required>

    <label>Jam Selesai</label>
    <input type="time" name="jam_selesai" value="{{ old('jam_selesai', \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i')) }}" required>

    <label>Ruangan</label>
    <input type="text" name="ruangan" value="{{ old('ruangan', $jadwal->ruangan) }}" required>

    <br><br>

    <button class="btn btn-success" type="submit">
        <i class="fa-solid fa-save"></i> Update
    </button>

    <a href="{{ route('jadwal.index') }}" class="btn btn-danger">
        <i class="fa-solid fa-arrow-left"></i> Kembali
    </a>
</form>
</div>

@endsection
