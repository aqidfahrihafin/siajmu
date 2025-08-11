<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Kelas;

class SiswaController extends Controller
{
    public function index()
    {
        $data = Siswa::all();
        return view('siswa.siswa', compact('data'));
    }

    public function tambah()
    {
        $dataKelas = Kelas::all(); // Kirim data kelas ke view
        return view('siswa.tambah', compact('dataKelas'));
    }

    public function simpan(Request $request)
    {
        $request->validate([
            'nama' => 'required|string',
            'kode' => 'required|string',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'id_kelas' => 'required|exists:kelas,id',
        ]);

        $data = [
            'nama' => $request->nama,
            'kode' => $request->kode,
            'jenis_kelamin' => $request->jenis_kelamin,
            'id_kelas' => $request->id_kelas, // Simpan ID saja
        ];

        Siswa::create($data);

        return redirect('akademik/siswa');
    }

    public function edit($id)
    {
        $data = Siswa::findOrFail($id);
        $dataKelas = Kelas::all(); // Kirim data kelas untuk dropdown

        return view('siswa.edit', compact('data', 'dataKelas'));
    }
    public function update(Request $request, $id)
{
    $request->validate([
        'nama' => 'required|string',
        'kode' => 'required|string',
        'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
        'id_kelas' => 'required|exists:kelas,id',
    ]);

    $siswa = Siswa::findOrFail($id);
    $siswa->update([
        'nama' => $request->nama,
        'kode' => $request->kode,
        'jenis_kelamin' => $request->jenis_kelamin,
        'id_kelas' => $request->id_kelas,
    ]);

    return redirect('akademik/siswa')->with('success', 'Data siswa berhasil diperbarui.');
}


    public function delete(Request $request)
    {
        $data = Siswa::findOrFail($request->id);
        $data->delete();

        return redirect('akademik/siswa');
    }
}
