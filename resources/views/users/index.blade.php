@extends('layouts.layout')

@section('content')
    <div class="content-header">
        <h1 class="page-title">Kelola Pengguna</h1>
        <a href="{{ route('users.create') }}" class="btn btn-primary"><i class="fa-solid fa-folder-plus"></i> Tambah Data</a>
    </div>

    @if(session('success'))
        <div style="margin-bottom:10px;color:green">{{ session('success') }}</div>
    @endif

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
        <label style="font-size: 14px;">
            Show
            <select style="padding: 4px; border: 1px solid #ccc; border-radius: 4px; width: 60px;">
                <option>10</option>
                <option>25</option>
                <option>50</option>
                <option>100</option>
            </select>
            entries
        </label>

        <div style="display: flex; align-items: center; gap: 8px;">
            <span style="font-size: 14px;">Search:</span>
            <input type="text" placeholder="Type to search..." style="padding: 6px; border: 1px solid #ccc; border-radius: 4px; width: 200px;">
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Level</th>
                <th style="text-align:center;">Aksi</th>
            </tr>
        </thead>
        <tbody>
        @forelse($users as $user)
            <tr>
                <td>{{ $users->firstItem() ? $users->firstItem() + $loop->index : $loop->iteration }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->level }}</td>
                <td style="display:flex; justify-content:center; gap:6px;">
                    <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning" title="Edit">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </a>
                    <form method="POST" action="{{ route('users.destroy', $user->id) }}" style="display:inline-block">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger" type="button" title="Hapus" onclick="openDeleteModal(this, 'Hapus pengguna ini?')">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" style="text-align:center; padding:15px;">
                    <i class="fa-solid fa-circle-info"></i>
                    Data pengguna belum tersedia
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>

    {{ $users->links() ?? '' }}
@endsection