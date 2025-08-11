<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DataOption;
use Illuminate\Support\Facades\DB;

class SettingSystemController extends Controller
{
    public function index()
{
    $validIP = DB::table('data_option')->where('entity', 'IP Valid')->first();
    $statusValidasi = DB::table('data_option')->where('entity', 'Status Validasi Sistem')->first();
    $validasiAktif = DB::table('data_option')->where('entity', 'aktifkan_validasi')->value('nama');

    if (is_null($validasiAktif)) {
        $validasiAktif = 1;
    } else {
        $validasiAktif = (int) $validasiAktif;
    }

    $rateGaji = DB::table('data_option')->where('entity', 'rate_gaji')->first();
    $pesanWa = DataOption::where('entity', 'pesan_wa')->first();

    // Jika belum ada, buat dummy object supaya tidak error di view
    if (!$validIP) {
        $validIP = (object) ['id' => null, 'nama' => ''];
    }

    if (!$statusValidasi) {
        $statusValidasi = (object) ['id' => null, 'nama' => ''];
    }

    if (!$rateGaji) {
        $rateGaji = (object) ['id' => null, 'nama' => '10000']; // default awal jika belum ada
    }

    return view('setting.index', [
        'validIP' => $validIP,
        'statusValidasi' => $statusValidasi,
        'validasiAktif' => $validasiAktif,
        'rateGaji' => $rateGaji,
        'pesanWa' => $pesanWa
    ]);
}

public function updateIP(Request $request)
{
    $request->validate([
        'validIP' => 'required|string',
        'statusValidasi' => 'required|in:IP',
        'aktifkan_validasi' => 'required|in:0,1'
    ]);

    DB::table('data_option')->updateOrInsert(
        ['entity' => 'IP Valid'],
        ['nama' => $request->validIP]
    );

    DB::table('data_option')->updateOrInsert(
        ['entity' => 'Status Validasi Sistem'],
        ['nama' => $request->statusValidasi]
    );

    DB::table('data_option')->updateOrInsert(
        ['entity' => 'aktifkan_validasi'],
        ['nama' => (int) $request->aktifkan_validasi] // <-- DIPERBAIKI DI SINI
    );

    session()->flash('success_ip', 'Pengaturan IP berhasil diperbarui.');
    return redirect()->route('setting-system');
}


public function updateRate(Request $request)
{
    $request->validate([
        'rate_gaji' => 'required|numeric|min:0'
    ]);

    DB::table('data_option')->updateOrInsert(
        ['entity' => 'rate_gaji'],
        ['nama' => $request->rate_gaji, 'updated_at' => now()]
    );

    session()->flash('success_rate', 'Rate gaji berhasil diperbarui.');
    return redirect()->route('setting-system');
}
public function updatePesanWA(Request $request)
{
    $request->validate([
        'pesan_wa' => 'required|string'
    ]);

    \App\Models\DataOption::updateOrInsert(
        ['entity' => 'pesan_wa'], // kolom unik yang jadi acuan
        ['nama' => $request->pesan_wa, 'updated_at' => now()]
    );

    return back()->with('success_pesan_wa', 'Pesan WA berhasil diperbarui.');
}


}
