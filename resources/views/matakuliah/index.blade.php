@extends('layouts.layout')

@section('content')

{{-- ================= HEADER ================= --}}
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
    <h1 class="page-title">Data Matakuliah</h1>

    <a href="{{ route('matakuliah.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-folder-plus"></i> Tambah Data
    </a>
</div>

{{-- ================= ALERT SUCCESS ================= --}}
@if(session('success'))
    <div style="
        background:#d1e7dd;
        color:#0f5132;
        padding:10px 15px;
        border-radius:6px;
        margin-bottom:15px;">
        <i class="fa-solid fa-circle-check"></i>
        {{ session('success') }}
    </div>
@endif

{{-- ================= SHOW ENTRIES & SEARCH ================= --}}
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

{{-- ================= TABLE ================= --}}
<table>
    <tr>
        <th style="text-align:center;">No</th>
        <th style="text-align:left;">Kode Matakuliah</th>
        <th style="text-align:left;">Nama Matakuliah</th>
        <th style="text-align:center;">SKS</th>
        <th style="text-align:center;">Aksi</th>
    </tr>

    @forelse ($matakuliah as $mk)
    <tr>
        <td style="text-align:center;">{{ $loop->iteration }}</td>
        <td style="text-align:left;">{{ $mk->kode_matakuliah }}</td>
        <td style="text-align:left;">{{ $mk->nama_matakuliah }}</td>
        <td style="text-align:center;">{{ $mk->sks }}</td>

        <td style="display:flex; justify-content:center; gap:6px;">
            {{-- EDIT --}}
            <a href="{{ route('matakuliah.edit', $mk->id) }}"
               class="btn btn-warning"
               title="Edit">
                <i class="fa-solid fa-pen-to-square"></i>
            </a>

            {{-- HAPUS --}}
            <button type="button"
                class="btn btn-danger"
                title="Hapus"
                onclick="openDeleteModal('{{ route('matakuliah.destroy', $mk->id) }}', 'Apakah Anda yakin ingin menghapus data matakuliah ini?')">
                <i class="fa-solid fa-trash"></i>
            </button>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="5" style="text-align:center; padding:15px;">
            <i class="fa-solid fa-circle-info"></i>
            Data matakuliah belum tersedia
        </td>
    </tr>
    @endforelse
</table>

@endsection
