@extends('layouts.layout')

@section('content')
    <div class="content-header">
        <h1 class="page-title">Daftar KRS</h1>
        <a href="{{ route('krs.create') }}" class="btn btn-primary"><i class="fa-solid fa-folder-plus"></i> Tambah Data</a>
    </div>

    @if(session('success'))
        <div style="margin-bottom:10px;color:green">{{ session('success') }}</div>
    @endif

    @if(isset($mahasiswa))
        <div style="margin-bottom:8px; padding:8px; background:#f8fafc; border:1px solid #e5e7eb; border-radius:6px;">
            <strong>NIM:</strong> {{ $mahasiswa->nim ?? '-' }} &nbsp; | &nbsp;
            <strong>Nama:</strong> {{ $mahasiswa->nama ?? session('user_name') }} &nbsp; | &nbsp;
            <strong>Program Studi:</strong> {{ $mahasiswa->jurusan->nama_jurusan ?? '-' }}
        </div>
    @endif

    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr>
                <th style="text-align: center; width: 5%;">#</th>
                <th style="text-align: left; width: 15%;">Kode MK</th>
                <th style="text-align: left; width: 25%;">Mata Kuliah</th>
                <th style="text-align: center; width: 10%;">SKS</th>
                <th style="text-align: left; width: 20%;">Dosen Pengampu</th>
                <th style="text-align: left; width: 10%;">Hari</th>
                <th style="text-align: left; width: 15%;">Jam</th>
                <th style="text-align: center; width: 10%;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($krs as $row)
            <tr>
                <td style="text-align: center;">{{ $krs->firstItem() ? $krs->firstItem() + $loop->index : $loop->iteration }}</td>
                <td style="text-align: left;">{{ $row->kode_matakuliah ?? '-' }}</td>
                <td style="text-align: left;">{{ $row->nama_matakuliah ?? '-' }}</td>
                <td style="text-align: center;">{{ $row->sks ?? '-' }}</td>
                <td style="text-align: left;">{{ $row->dosen_pengampu ?? '-' }}</td>
                <td style="text-align: left;">{{ $row->hari ?? '-' }}</td>
                <td style="text-align: left;">{{ $row->jam_mulai ? $row->jam_mulai . ' - ' . $row->jam_selesai : '-' }}</td>
                <td style="display:flex; justify-content:center; gap:6px;">
                    <a href="{{ route('krs.edit', $row->id) }}" class="btn btn-warning" title="Edit">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </a>
                    <form method="POST" action="{{ route('krs.destroy', $row->id) }}" style="display:inline-block">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger" type="button" title="Hapus" onclick="openDeleteModal(this, 'Hapus KRS ini?')">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align:center; padding:15px;">
                    <i class="fa-solid fa-circle-info"></i>
                    Data KRS belum tersedia. Silakan lakukan pengisian KRS
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{ $krs->links() ?? '' }}
@endsection