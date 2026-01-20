@extends('layouts.layout')

@section('content')

{{-- ================= HEADER ================= --}}
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
    <h1 class="page-title">Data Jadwal</h1>

    <a href="{{ route('jadwal.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-folder-plus"></i> Tambah Data
    </a>
</div>

{{-- ================= ALERT ================= --}}
@if(session('success'))
<div style="background:#d1e7dd;color:#0f5132;padding:10px;border-radius:6px;margin-bottom:15px;">
    <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
</div>
@endif

{{-- ================= FILTER ================= --}}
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
        <th style="text-align:left;">Kode Jadwal</th>
        <th style="text-align:left;">Matakuliah</th>
        <th style="text-align:left;">Dosen</th>
        <th style="text-align:center;">Hari</th>
        <th style="text-align:center;">Jam</th>
        <th style="text-align:center;">Ruangan</th>
        <th style="text-align:center;">Aksi</th>
    </tr>

    @forelse($jadwal as $j)
    <tr>
        <td style="text-align:center;">{{ $loop->iteration }}</td>
        <td style="text-align:left;">{{ $j->kode_jadwal }}</td>
        <td style="text-align:left;">{{ $j->matakuliah->nama_matakuliah ?? '-' }}</td>
        <td style="text-align:left;">{{ $j->dosen->nama_dosen ?? '-' }}</td>
        <td style="text-align:center;">{{ $j->hari }}</td>
        <td style="text-align:center;">{{ $j->jam_mulai && $j->jam_selesai? \Carbon\Carbon::parse($j->jam_mulai)->format('H:i') . ' - ' . \Carbon\Carbon::parse($j->jam_selesai)->format('H:i') : '-' }}</td>
        <td style="text-align:center;">{{ $j->ruangan }}</td>

        <td style="display:flex; gap:6px; justify-content:center;">
            {{-- EDIT --}}
            <a href="{{ route('jadwal.edit', $j->id) }}"
               class="btn btn-warning" title="Edit">
                <i class="fa-solid fa-pen-to-square"></i>
            </a>

            {{-- DELETE --}}
            <button type="button"
                class="btn btn-danger"
                title="Hapus"
                onclick="openDeleteModal('{{ route('jadwal.destroy', $j->id) }}', 'Apakah Anda yakin ingin menghapus data jadwal ini?')">
                <i class="fa-solid fa-trash"></i>
            </button>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="8" style="text-align:center; padding:15px;">
            <i class="fa-solid fa-circle-info"></i>
            Data jadwal belum tersedia
        </td>
    </tr>
    @endforelse
</table>

@endsection
