<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\Jadwal;
use Carbon\Carbon;

class KirimNotifikasiGuru extends Command
{
    protected $signature = 'kirim:notifikasi-guru';
    protected $description = 'Kirim notifikasi WhatsApp otomatis ke guru yang punya jadwal hari ini';

    public function handle()
    {
        date_default_timezone_set('Asia/Jakarta');
        $today = date('Y-m-d');
        $now = Carbon::now();

        $jadwals = Jadwal::with(['staf', 'kelas', 'mapel'])
            ->whereDate('tanggal', $today)
            ->get();

        foreach ($jadwals as $jadwal) {
            if (!$jadwal->staf || !$jadwal->staf->no_wa) continue;

            $jamMulai = Carbon::parse($jadwal->jam_mulai)->subHour();

            // Kirim hanya jika sekarang == 1 jam sebelum jadwal
            if ($now->format('H:i') == $jamMulai->format('H:i')) {
                $namaGuru = $jadwal->staf->nama;
                $noWa = $jadwal->staf->no_wa;
                $kelas = $jadwal->kelas->nama;
                $mapel = $jadwal->mapel->nama;
                $jamAwal = $jadwal->jam_mulai;
                $jamAkhir = $jadwal->jam_selesai;

                $linkJurnal = url('/jurnal/' . $jadwal->id);

                $pesan = "Assalamu’alaikum wr. wb. Selamat pagi Bapak/Ibu {$namaGuru}. 
Hari ini Anda memiliki jadwal mengajar di Kelas {$kelas}, Mata Pelajaran {$mapel}, jam {$jamAwal} – {$jamAkhir}. 
Harap mengisi jurnal & absensi siswa di halaman berikut:
{$linkJurnal}";

                // Kirim via Fonnte
                $response = Http::withHeaders([
                    'Authorization' => 'API_KEY_ANDA',
                ])->asForm()->post('https://api.fonnte.com/send', [
                    'target' => $noWa,
                    'message' => $pesan,
                    'delay' => 2,
                ]);

                $this->info("Pesan terkirim ke: {$noWa} | Status: " . $response->body());
            }
        }

        return 0;
    }
}
