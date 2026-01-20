<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use App\Models\Jurusan;

class MahasiswaController extends Controller
{
    public function index()
    {
        $data = Mahasiswa::with('jurusan')->get();
        return view('mahasiswa.index', compact('data'));
    }

    public function create()
    {
        $jurusan = Jurusan::all();  // <--- WAJIB ADA
        return view('mahasiswa.create', compact('jurusan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nim' => 'required|string|max:255|unique:mahasiswa,nim',
            'jurusan_id' => 'required|exists:jurusan,id',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            $mhs = new Mahasiswa();
            $mhs->nama = $request->nama;
            $mhs->nim = $request->nim;
            $mhs->jurusan_id = $request->jurusan_id;

            if ($request->hasFile('foto')) {
                $file = $request->file('foto');
                $namaFoto = time()."_".$file->getClientOriginalName();
                $file->move(public_path('uploads/mahasiswa'), $namaFoto);
                $mhs->foto = $namaFoto;
            }

            $mhs->save();

            return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil ditambahkan.');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', 'NIM sudah digunakan. Silakan gunakan NIM yang berbeda.');
        }
    }

    public function edit($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        $jurusan = Jurusan::all(); // <--- WAJIB

        return view('mahasiswa.edit', compact('mahasiswa', 'jurusan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nim' => 'required|string|max:255|unique:mahasiswa,nim,' . $id,
            'jurusan_id' => 'required|exists:jurusan,id',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            $mhs = Mahasiswa::findOrFail($id);
            $mhs->nama = $request->nama;
            $mhs->nim = $request->nim;
            $mhs->jurusan_id = $request->jurusan_id;

            if ($request->hasFile('foto')) {
                $file = $request->file('foto');
                $namaFoto = time()."_".$file->getClientOriginalName();
                $file->move(public_path('uploads/mahasiswa'), $namaFoto);
                $mhs->foto = $namaFoto;
            }

            $mhs->save();

            return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil diperbarui.');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->back()->with('error', 'NIM sudah digunakan. Silakan gunakan NIM yang berbeda.');
        }
    }

    public function destroy($id)
    {
        Mahasiswa::destroy($id);
        return redirect()->route('mahasiswa.index');
    }
}
