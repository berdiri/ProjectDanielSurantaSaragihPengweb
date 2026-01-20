@extends('layouts.layout')

@section('content')

{{-- ================= HEADER ================= --}}
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
    <h1 class="page-title">Data Dosen</h1>

    <a href="{{ route('dosen.create') }}" class="btn btn-primary">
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

{{-- ================= FILTER AND SEARCH ================= --}}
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
        <th style="text-align:left;">NIDN</th>
        <th style="text-align:left;">Nama Dosen</th>
        <th style="text-align:center;">Aksi</th>
    </tr>

    @forelse ($dosen as $ds)
    <tr>
        <td style="text-align:center;">{{ $loop->iteration }}</td>
        <td style="text-align:left;">{{ $ds->nidn }}</td>
        <td style="text-align:left;">{{ $ds->nama_dosen }}</td>

        <td style="display:flex; justify-content:center; gap:6px;">
            {{-- EDIT --}}
            <a href="{{ route('dosen.edit', $ds->id) }}"
               class="btn btn-warning"
               title="Edit">
                <i class="fa-solid fa-pen-to-square"></i>
            </a>

            {{-- HAPUS --}}
            <button type="button"
                class="btn btn-danger"
                title="Hapus"
                onclick="openDeleteModal('{{ route('dosen.destroy', $ds->id) }}', 'Apakah Anda yakin ingin menghapus data dosen ini?')">
                <i class="fa-solid fa-trash"></i>
            </button>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="4" style="text-align:center; padding:15px;">
            <i class="fa-solid fa-circle-info"></i>
            Data dosen belum tersedia
        </td>
    </tr>
    @endforelse
</table>

@endsection
