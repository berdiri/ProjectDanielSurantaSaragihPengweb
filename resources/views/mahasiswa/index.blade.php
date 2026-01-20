@extends('layouts.layout')

@section('content')

{{-- HEADER --}}
<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
    <h1 class="page-title">Data Mahasiswa</h1>

    <a href="{{ route('mahasiswa.create') }}" class="btn btn-primary">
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

{{-- TABLE --}}
<table>
    <tr>
        <th style="text-align:center;">Foto</th>
        <th style="text-align:center;">NIM</th>
        <th style="text-align:center;">Nama</th>
        <th style="text-align:center;">Jurusan</th>
        <th style="text-align:center;">Aksi</th>
    </tr>

    @forelse($data as $m)
    <tr>
        <td style="text-align:center;">
            @if($m->foto)
                <img src="{{ asset('uploads/mahasiswa/'.$m->foto) }}"
                     width="60" style="border-radius:6px;">
            @else
                -
            @endif
        </td>

        <td style="text-align:center;">{{ $m->nim }}</td>
        <td style="text-align:center;">{{ $m->nama }}</td>
        <td style="text-align:center;">{{ $m->jurusan->nama_jurusan }}</td>

        <td style="display:flex; gap:6px; justify-content:center;">
            {{-- EDIT --}}
            <a href="{{ route('mahasiswa.edit', $m->id) }}"
               class="btn btn-warning" title="Edit">
                <i class="fa-solid fa-pen-to-square"></i>
            </a>

            {{-- HAPUS --}}
            <button type="button"
                class="btn btn-danger"
                title="Hapus"
                onclick="openDeleteModal('{{ route('mahasiswa.destroy', $m->id) }}', 'Apakah Anda yakin ingin menghapus data ini?')">
                <i class="fa-solid fa-trash"></i>
            </button>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="5" style="text-align:center; padding:15px;">
            <i class="fa-solid fa-circle-info"></i>
            Data mahasiswa belum tersedia
        </td>
    </tr>
    @endforelse
</table>

@endsection
