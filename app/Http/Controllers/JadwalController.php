<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Matakuliah;
use App\Models\Dosen;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function index()
    {
        $jadwal = Jadwal::with(['matakuliah', 'dosen'])->get();
        return view('jadwal.index', compact('jadwal'));
    }

    public function create()
    {
        $matakuliah = Matakuliah::all();
        $dosen = Dosen::all();
        return view('jadwal.create', compact('matakuliah','dosen'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_jadwal'   => 'required|unique:jadwal,kode_jadwal',
            'id_matakuliah' => 'required|exists:matakuliah,id',
            'id_dosen'      => 'required|exists:dosen,id',
            'hari'          => 'required',
            'jam_mulai'     => 'required|date_format:H:i',
            'jam_selesai'   => 'required|date_format:H:i|after:jam_mulai',
            'ruangan'       => 'required',
        ], [
            'jam_mulai.date_format' => 'The jam mulai field must be in the format HH:mm.',
            'jam_selesai.date_format' => 'The jam selesai field must be in the format HH:mm.',
            'jam_selesai.after' => 'The jam selesai field must be after the jam mulai field.',
        ]);

        Jadwal::create($validated);

        return redirect()->route('jadwal.index')
            ->with('success','Data jadwal berhasil ditambahkan');
    }

    public function edit(Jadwal $jadwal)
    {
        $matakuliah = Matakuliah::all();
        $dosen = Dosen::all();
        return view('jadwal.edit', compact('jadwal','matakuliah','dosen'));
    }

    public function update(Request $request, Jadwal $jadwal)
    {
        $validated = $request->validate([
            'kode_jadwal'   => 'required|unique:jadwal,kode_jadwal,' . $jadwal->id,
            'id_matakuliah' => 'required|exists:matakuliah,id',
            'id_dosen'      => 'required|exists:dosen,id',
            'hari'          => 'required',
            'jam_mulai'     => 'nullable|date_format:H:i',
            'jam_selesai'   => 'nullable|date_format:H:i|after:jam_mulai',
            'ruangan'       => 'required',
        ], [
            'jam_mulai.date_format' => 'The jam mulai field must be in the format HH:mm.',
            'jam_selesai.date_format' => 'The jam selesai field must be in the format HH:mm.',
            'jam_selesai.after' => 'The jam selesai field must be after the jam mulai field.',
        ]);

        $jadwal->update($validated);

        return redirect()->route('jadwal.index')
            ->with('success','Data jadwal berhasil diupdate');
    }

    public function destroy(Jadwal $jadwal)
    {
        $jadwal->delete();

        return redirect()->route('jadwal.index')
            ->with('success','Data jadwal berhasil dihapus');
    }
}
