@extends('layouts.layout')

@section('content')

    <h1 class="page-title">Tambah Pengguna</h1>

    @if($errors->any())
        <div style="color:red;margin-bottom:10px">
            <ul>
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('users.store') }}" method="POST" onsubmit="notifyAdd('Pengguna')">
        @csrf
        <div class="form-group">
            <label>Nama</label>
            <input type="text" name="name" value="{{ old('name') }}" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <div class="form-group">
            <label>Level</label>
            <select name="level" required>
                <option value="admin">Admin</option>
                <option value="mahasiswa" selected>Mahasiswa</option>
            </select>
        </div>

        <div style="display:flex; justify-content:flex-start; gap:8px; align-items:center;">
            <button class="btn btn-primary"><i class="fa-solid fa-save"></i> Simpan</button>
            <a href="{{ route('users.index') }}" class="btn btn-danger"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
        </div>
    </form>
@endsection