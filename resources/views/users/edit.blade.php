@extends('layouts.layout')

@section('content')

    <h1 class="page-title">Edit Pengguna</h1>

    @if($errors->any())
        <div style="color:red;margin-bottom:10px">
            <ul>
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('users.update', $user->id) }}" method="POST" onsubmit="notifyUpdate('Pengguna')">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Nama</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
        </div>

        <div class="form-group">
            <label>Password (kosongkan bila tidak ingin mengganti)</label>
            <input type="password" name="password">
        </div>

        <div class="form-group">
            <label>Level</label>
            <select name="level" required>
                <option value="admin" {{ $user->level === 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="mahasiswa" {{ $user->level === 'mahasiswa' ? 'selected' : '' }}>Mahasiswa</option>
            </select>
        </div>

        <div style="display:flex; justify-content:flex-start; gap:8px; align-items:center;">
            <button class="btn btn-success"><i class="fa-solid fa-save"></i> Perbarui</button>
            <a href="{{ route('users.index') }}" class="btn btn-danger"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
        </div>
    </form>
@endsection