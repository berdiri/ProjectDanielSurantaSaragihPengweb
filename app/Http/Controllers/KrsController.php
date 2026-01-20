<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Krs;
use App\Models\Matakuliah;
use App\Models\Mahasiswa;
use App\Models\Jadwal;
use Carbon\Carbon;

class KrsController extends Controller
{
    public function index()
    {
        $userId = session('user_id');

        $krs = Krs::with('matakuliah')->where('user_id', $userId)->paginate(10);

        // Format jam mulai/selesai agar hanya HH:mm
        $krs->getCollection()->transform(function ($item) {
            $mk = $item->matakuliah;

            $item->kode_matakuliah = $mk->kode_matakuliah ?? '-';
            $item->nama_matakuliah = $mk->nama_matakuliah ?? '-';
            $item->sks = $mk->sks ?? '-';

            $jadwal = $mk ? Jadwal::with('dosen')->where('id_matakuliah', $mk->id)->first() : null;

            $item->dosen_pengampu = $jadwal->dosen->nama_dosen ?? '-';
            $item->hari = $jadwal->hari ?? '-';
            $item->jam_mulai = $jadwal && $jadwal->jam_mulai ? Carbon::parse($jadwal->jam_mulai)->format('H:i') : '-';
            $item->jam_selesai = $jadwal && $jadwal->jam_selesai ? Carbon::parse($jadwal->jam_selesai)->format('H:i') : '-';
            $item->jam = ($item->jam_mulai !== '-' && $item->jam_selesai !== '-') 
                ? $item->jam_mulai . ' - ' . $item->jam_selesai
                : '-';

            return $item;
        });

        $mahasiswa = null;
        $userName = session('user_name');
        if ($userName) {
            $mahasiswa = Mahasiswa::with('jurusan')
                ->whereRaw('LOWER(nama) = ?', [strtolower($userName)])
                ->orWhere('nim', $userName)
                ->first();
        }

        return view('krs.index', compact('krs', 'mahasiswa'));
    }

    public function create()
    {
        $matakuliah = Matakuliah::all();
        return view('krs.create', compact('matakuliah'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'matakuliah_id' => 'required|exists:matakuliah,id',
        ]);

        $jadwal = Jadwal::where('id_matakuliah', $request->matakuliah_id)->first();

        Krs::create([
            'user_id' => session('user_id'),
            'matakuliah_id' => $request->matakuliah_id,
            'jam_mulai' => $jadwal ? $jadwal->jam_mulai : null,
            'jam_selesai' => $jadwal ? $jadwal->jam_selesai : null,
        ]);

        return redirect()->route('krs.index')->with('success', 'KRS berhasil ditambahkan');
    }

    public function edit($id)
    {
        $krs = Krs::findOrFail($id);
        if ($krs->user_id !== session('user_id')) {
            return redirect()->route('krs.index')->with('error', 'Akses ditolak');
        }

        $matakuliah = Matakuliah::all();
        return view('krs.edit', compact('krs', 'matakuliah'));
    }

    public function update(Request $request, $id)
    {
        $krs = Krs::findOrFail($id);
        if ($krs->user_id !== session('user_id')) {
            return redirect()->route('krs.index')->with('error', 'Akses ditolak');
        }

        $request->validate([
            'matakuliah_id' => 'required|exists:matakuliah,id',
        ]);

        $jadwal = Jadwal::where('id_matakuliah', $request->matakuliah_id)->first();

        $krs->matakuliah_id = $request->matakuliah_id;
        $krs->jam_mulai = $jadwal ? $jadwal->jam_mulai : null;
        $krs->jam_selesai = $jadwal ? $jadwal->jam_selesai : null;
        $krs->save();

        return redirect()->route('krs.index')->with('success', 'KRS diperbarui');
    }

    public function destroy($id)
    {
        $krs = Krs::findOrFail($id);
        if ($krs->user_id !== session('user_id')) {
            return redirect()->route('krs.index')->with('error', 'Akses ditolak');
        }

        $krs->delete();
        return redirect()->route('krs.index')->with('success', 'KRS dihapus');
    }
}
