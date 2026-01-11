<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Staf;
use App\Models\User;
use App\Models\Jadwal;
use App\Models\Absensi;
use App\Models\MataPelajaran;
use App\Models\Kelas;
use App\Models\Siswa;
use Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
class DashboardController extends Controller
{
   public function index (){   
    $data = [];
    $hariIni = Carbon::now()->locale('id')->dayName;
    $start = Carbon::now()->startOfMonth();
    $end = Carbon::now()->endOfMonth();

    // Default
    $totalGuru = 0;
    $totalMataPelajaran = 0;
    $totalKelas = 0;
    $totalsiswa = 0;
    $totalAbsenTercatat = 0;
    $topStafHadir = collect();

    // 🔑 PERBAIKAN UTAMA (1 BARIS PENTING)
    $user = Auth::user();

    // Jika belum login, langsung arahkan ke login
    if (!$user) {
        return redirect()->route('login');
    }

    if($user->role == 'Guru'){
        $guru = Staf::where('user_id', $user->id)->first();

        if ($guru) {
            $jadwal = Jadwal::where('id_guru', $guru->id)
                ->orderByRaw("
                    FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu')
                ")
                ->orderBy('jam_mulai')
                ->get();

            $data = $jadwal->groupBy('hari');
        }

        $totalsiswa = 0;

    } else {
        // Admin
        $totalGuru = Staf::count();
        $totalMataPelajaran = MataPelajaran::count();
        $totalKelas = Kelas::count();
        $totalsiswa = Siswa::count();
        $totalAbsenTercatat = Absensi::whereBetween('tanggal', [$start, $end])->count();

        $topStafHadir = DB::table('absensi')
            ->join('jadwal', 'absensi.id_jadwal', '=', 'jadwal.id')
            ->join('staf', 'jadwal.id_guru', '=', 'staf.id')
            ->select(
                'staf.nama',
                DB::raw('COUNT(absensi.id) as total_hadir'),
                DB::raw("SUM(CASE WHEN TIMESTAMPDIFF(MINUTE, jadwal.jam_mulai, absensi.jam_absen) <= 15 THEN 1 ELSE 0 END) as tepat_waktu_count"),
                DB::raw("SUM(CASE WHEN TIMESTAMPDIFF(MINUTE, jadwal.jam_mulai, absensi.jam_absen) > 15 
                    AND absensi.jam_absen <= DATE_ADD(jadwal.jam_mulai, INTERVAL TIMESTAMPDIFF(MINUTE, jadwal.jam_mulai, jadwal.jam_selesai)/2 MINUTE) 
                    THEN 1 ELSE 0 END) as lumayan_count"),
                DB::raw("SUM(CASE WHEN absensi.jam_absen > DATE_ADD(jadwal.jam_mulai, INTERVAL TIMESTAMPDIFF(MINUTE, jadwal.jam_mulai, jadwal.jam_selesai)/2 MINUTE) 
                    THEN 1 ELSE 0 END) as telat_count")
            )
            ->where('absensi.status_kehadiran', 'Hadir')
            ->whereBetween('absensi.tanggal', [$start, $end])
            ->groupBy('staf.nama')
            ->orderByDesc('total_hadir')
            ->limit(5)
            ->get();
    }

    return view('dashboard', compact(
        'data',
        'hariIni',
        'totalGuru',
        'totalMataPelajaran',
        'totalKelas',
        'totalsiswa',
        'totalAbsenTercatat',
        'topStafHadir'
    ));
}

}
