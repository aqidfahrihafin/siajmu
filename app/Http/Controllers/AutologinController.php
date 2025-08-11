<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Jadwal;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AutoLoginController extends Controller
{
    public function handleAutoLogin($token, Request $request)
    {
        $user = User::where('login_token', $token)->first();

        if (!$user) {
            abort(403, 'Token tidak valid.');
        }

        $jadwalId = $request->query('jadwal');
        $type = $request->query('type');

        // Cek apakah jadwal tersedia
        if ($jadwalId) {
            $jadwal = Jadwal::find($jadwalId);
            if (!$jadwal) {
                abort(403, 'Jadwal tidak ditemukan.');
            }

            // Cek apakah hari ini sama dengan hari jadwal
            $hariIni = strtolower(Carbon::now()->locale('id')->isoFormat('dddd'));
            if (strtolower($jadwal->hari) !== $hariIni) {
                abort(403, 'Link autologin hanya berlaku di hari ' . ucfirst($jadwal->hari) . '.');
            }

            // Cek apakah waktu sekarang sudah lewat jam_selesai
            $now = Carbon::now()->format('H:i');
            if ($now > $jadwal->jam_selesai) {
                abort(403, 'Link autologin sudah kedaluwarsa.');
            }
        }

        // Login user
        Auth::login($user);

        // Redirect ke dashboard
        return redirect()->route('dashboard', [
            'autologin' => 1,
            'jadwal' => $jadwalId,
            'type' => $type
        ]);
    }
}
