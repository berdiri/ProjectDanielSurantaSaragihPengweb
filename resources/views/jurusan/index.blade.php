@extends('layouts.layout')

@section('content')

{{-- HEADER --}}
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
    <h1 class="page-title">Data Jurusan</h1>

    <a href="{{ route('jurusan.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-folder-plus"></i> Tambah Data
    </a>
</div>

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

<div class="card">
<table>
    <thead>
        <tr>
            <th style="text-align:center;">No</th>
            <th style="text-align:left;">Nama Jurusan</th>
            <th style="text-align:center;">Jenjang Pendidikan</th>
            <th style="text-align:center;">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($jurusan as $i => $j)
        <tr>
            <td style="text-align:center;">{{ $i + 1 }}</td>
            <td style="text-align:left;">{{ $j->nama_jurusan }}</td>
            <td style="text-align:center;">{{ $j->jenjang_pendidikan }}</td>
            <td style="display:flex; gap:6px; justify-content:center;">
                <a href="{{ route('jurusan.edit', $j->id) }}"
                   class="btn btn-warning">
                    <i class="fa-solid fa-pen-to-square"></i>
                </a>

                <form action="{{ route('jurusan.destroy', $j->id) }}"
                      method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger" type="button" onclick="openDeleteModal(this, 'Hapus data jurusan?')">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="4" style="text-align:center; padding:15px;">
                <i class="fa-solid fa-circle-info"></i>
                Data jurusan belum tersedia
            </td>
        </tr>
        @endforelse
    </tbody>
</table>
</div>

@endsection
