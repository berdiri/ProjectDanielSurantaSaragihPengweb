@extends('layouts.layout')

@section('content')

    <h1 class="page-title">Tambah KRS</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('krs.store') }}">
        @csrf

        <div class="form-group">
            <label>Matakuliah</label>
            <select name="matakuliah_id" required>
                @foreach($matakuliah as $m)
                    <option value="{{ $m->id }}" {{ old('matakuliah_id') == $m->id ? 'selected' : '' }}>{{ $m->nama_matakuliah }}</option>
                @endforeach
            </select>
        </div>

        <div style="display:flex; justify-content:flex-start; gap:8px; align-items:center;">
            <button class="btn btn-primary"><i class="fa-solid fa-save"></i> Simpan</button>
            <a href="{{ route('krs.index') }}" class="btn btn-danger"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
        </div>
    </form>
@endsection