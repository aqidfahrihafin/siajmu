<?php
namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use App\Models\Jadwal;
use App\Models\DataOption;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule)
    {
        $schedule->call(function () {
            Log::info("🚀 Menjalankan tugas pengiriman WA otomatis...");

            $now = Carbon::now('Asia/Jakarta');
            $batasAkhir = $now->copy()->addHour();
            $hariIni = $now->locale('id')->isoFormat('dddd');

            $token = DataOption::where('entity', 'login_token')->value('nama');
            if (!$token) {
                Log::error('❌ Token login WhatsApp tidak ditemukan!');
                return;
            }

            $jadwalHariIni = Jadwal::with(['staf.user', 'kelas', 'mataPelajaran'])
                ->where('hari', $hariIni)
                ->whereTime('jam_mulai', '>=', $now->format('H:i'))
                ->whereTime('jam_mulai', '<=', $batasAkhir->format('H:i'))
                ->where(function ($query) use ($now) {
                    $query->whereNull('wa_terkirim_date')
                          ->orWhere('wa_terkirim_date', '!=', $now->toDateString());
                })
                ->get();

            Log::info("📌 Jumlah jadwal ditemukan: " . $jadwalHariIni->count());

            foreach ($jadwalHariIni as $jadwal) {
                $staf = $jadwal->staf;
                $user = $staf?->user;

                if (!$user) {
                    Log::error("❌ User tidak ditemukan untuk staf ID: " . ($staf?->id ?? 'NULL'));
                    continue;
                }

                if (!$staf || !$staf->no_wa) {
                    Log::warning("❗ Staf tidak ditemukan atau tidak punya nomor WA untuk jadwal ID {$jadwal->id}");
                    continue;
                }

                // Buat token login jika belum ada
                if (!$user->login_token) {
                    $user->login_token = Str::random(32);
                    $user->save();
                }

                $kelas = $jadwal->kelas->nama ?? '-';
                $mapel = $jadwal->mataPelajaran->nama ?? '-';
                $jam = $jadwal->jam_mulai . ' - ' . $jadwal->jam_selesai;

                $autologinLink = config('app.url') . '/autologin/' . $user->login_token
                               . '?jadwal=' . $jadwal->id . '&from=autologin';

                $pesanTemplate = DataOption::where('entity', 'pesan_wa')->value('nama') ?? "Assalamu'alaikum wr. wb.

Selamat pagi Bapak/Ibu {NAMA}. Hari ini Anda memiliki jadwal mengajar di MI Miftahul Ulum Kapedi dengan rincian sebagai berikut:

📚 Kelas: {KELAS} 
📖 Mata Pelajaran: {MAPEL}  
🕒 Waktu: {JAM}  

Silakan mengisi jurnal dan absensi siswa melalui tautan berikut:  
{LINK}

Terima kasih atas dedikasinya.  
Wassalamu'alaikum wr. wb.";

                $pesan = str_replace(
                    ['{NAMA}', '{KELAS}', '{MAPEL}', '{JAM}', '{LINK}'],
                    [$staf->nama, $kelas, $mapel, $jam, $autologinLink],
                    $pesanTemplate
                );

                try {
                    sendWa($staf->no_wa, $pesan);

                    // ✅ PENTING: simpan tanggal terkirim
                    $jadwal->wa_terkirim_date = $now->toDateString();
                    $jadwal->save();

                    Log::info("✅ WA berhasil dikirim ke {$staf->no_wa}");
                } catch (\Exception $e) {
                    Log::error("❌ Gagal kirim WA ke {$staf->no_wa}: " . $e->getMessage());
                }
            }
        })->everyMinute()->timezone('Asia/Jakarta');
        
    }
}
