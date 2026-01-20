@extends('layouts.layout')

@section('content')
    <div class="content-header">
        <h1 class="page-title">Account</h1>
    </div>

    @if(session('success'))
        <div style="color:green;margin-bottom:10px">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div style="color:red;margin-bottom:10px">
            <ul>
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('profile.update') }}">
        @csrf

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

        <div style="display:flex; justify-content:flex-start; gap:8px; align-items:center;">
            <button class="btn btn-success"><i class="fa-solid fa-user-pen"></i> Update Account</button>
            <a href="{{ url('/dashboard') }}" class="btn btn-danger"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
        </div>
    </form>
@endsection