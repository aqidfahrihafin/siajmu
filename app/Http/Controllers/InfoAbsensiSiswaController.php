<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\AbsensiSiswa;
use App\Models\Siswa;
use App\Models\Staf;
use App\Models\Kelas;
use App\Models\Jadwal;

class InfoAbsensiSiswaController extends Controller
{
    // Menampilkan data absensi siswa secara umum
public function index(Request $request)
{
    $query = AbsensiSiswa::with(['siswa.kelas']);

    // Ambil input filter
    $id_siswa = $request->input('id_siswa');
    $id_kelas = $request->input('id_kelas');
    $tanggalAwal = $request->input('tanggalAwal');
    $tanggalAkhir = $request->input('tanggalAkhir');

    // Filter berdasarkan tanggal jika tersedia
    if ($tanggalAwal && $tanggalAkhir) {
        $query->whereBetween('tanggal', [$tanggalAwal, $tanggalAkhir]);
    }

    // Filter berdasarkan siswa
    if ($id_siswa) {
        $query->where('id_siswa', $id_siswa);
    }

    // Filter berdasarkan kelas
    if ($id_kelas) {
        $query->whereHas('siswa', function ($q) use ($id_kelas) {
            $q->where('id_kelas', $id_kelas);
        });
    }

    $data = $query->get();
    $dataGuru = Staf::where('id_jabatan', 2)->get();
    $datasiswa = Siswa::all();
    $datakelas = Kelas::all();

    return view('info-absensi-siswa.info-absensi-siswa', compact(
        'data', 'tanggalAwal', 'tanggalAkhir', 'id_siswa', 'id_kelas', 'dataGuru', 'datasiswa', 'datakelas'
    ));
}


    // Memfilter data berdasarkan tanggal, siswa, dan kelas
public function perbaruiData(Request $request)
{
    $tanggalAkhir = $request->tanggalAkhir ?? AbsensiSiswa::max('tanggal') ?? date("Y-m-d");
    $tanggalAwal = $request->tanggalAwal ?? AbsensiSiswa::min('tanggal') ?? date("Y-m-d");


    $id_siswa = $request->id_siswa;
    $id_kelas = $request->id_kelas;

    $query = AbsensiSiswa::with(['siswa.kelas'])
        ->whereBetween('tanggal', [$tanggalAwal, $tanggalAkhir]);

    if ($id_siswa) {
        $query->where('id_siswa', $id_siswa);
    }

    if ($id_kelas) {
        $query->whereHas('siswa', function ($q) use ($id_kelas) {
            $q->where('id_kelas', $id_kelas);
        });
    }

    $data = $query->get();

    return view('info-absensi-siswa.panel-detil-siswa', compact('data', 'tanggalAwal', 'tanggalAkhir'));
}


public function rekapData(Request $request)
{
    $tanggalAkhir = $request->tanggalAkhir ?? AbsensiSiswa::max('tanggal') ?? date("Y-m-d");
    $tanggalAwal = $request->tanggalAwal ?? AbsensiSiswa::min('tanggal') ?? date("Y-m-d");


    $id_siswa = $request->id_siswa;
    $id_kelas = $request->id_kelas;

    // Query absensi + filter
    $query = AbsensiSiswa::with(['siswa.kelas'])
        ->select(
            'id_siswa',
            DB::raw("SUM(CASE WHEN status_kehadiran_siswa = 'hadir' THEN 1 ELSE 0 END) as Hadir"),
            DB::raw("SUM(CASE WHEN status_kehadiran_siswa = 'izin' THEN 1 ELSE 0 END) as Izin"),
            DB::raw("SUM(CASE WHEN status_kehadiran_siswa = 'sakit' THEN 1 ELSE 0 END) as Sakit"),
            DB::raw("SUM(CASE WHEN status_kehadiran_siswa = 'Alpha' THEN 1 ELSE 0 END) as Alpha")
        )
        ->whereBetween('tanggal', [$tanggalAwal, $tanggalAkhir]);

    if ($id_siswa) {
        $query->where('id_siswa', $id_siswa);
    }

    if ($id_kelas) {
        $query->whereHas('siswa', function ($q) use ($id_kelas) {
            $q->where('id_kelas', $id_kelas);
        });
    }

    $absensisiswa = $query->groupBy('id_siswa')->get();

    // Susun hasil akhir
    $rekap = [];
    foreach ($absensisiswa as $a) {
        $siswa = $a->siswa;

        if ($siswa) {
            $rekap[] = [
                'siswa' => $siswa,
                'kelas' => $siswa->kelas->nama ?? '-',
                'Hadir' => $a->Hadir,
                'Izin' => $a->Izin,
                'Sakit' => $a->Sakit,
                'Alpha' => $a->Alpha,
            ];
        }
    }
    

    // Kirim ke view PDF
    $pdf = Pdf::loadView('info-absensi-siswa.info-absensi-siswa-rekap', compact(
        'rekap', 'tanggalAwal', 'tanggalAkhir', 'id_siswa', 'id_kelas'
    ));

    return $pdf->stream('RekapAbsensiSiswa.pdf', compact(
    'rekap', 'tanggalAwal', 'tanggalAkhir', 'id_kelas', 'id_siswa'
));

}

    // Mencetak PDF dari data absensi siswa
   public function cetakData(Request $request)
{
    $tanggalAkhir = $request->tanggalAkhir ?? AbsensiSiswa::max('tanggal') ?? date("Y-m-d");
    $tanggalAwal = $request->tanggalAwal ?? AbsensiSiswa::min('tanggal') ?? date("Y-m-d");


    $siswa = null;
    $id_siswa = $request->id_siswa;
    $id_kelas = $request->id_kelas;

    $query = AbsensiSiswa::with('siswa')
        ->whereBetween('tanggal', [$tanggalAwal, $tanggalAkhir]);

    if ($id_siswa) {
        $siswa = Siswa::find($id_siswa);
        $query->where('id_siswa', $id_siswa);
    }

    if ($id_kelas) {
        $query->whereHas('siswa', function ($q) use ($id_kelas) {
            $q->where('id_kelas', $id_kelas);
        });
    }

    $data = $query->get();

    $pdf = Pdf::loadView('info-absensi-siswa.info-absensi-siswa-cetak', compact(
        'data', 'tanggalAwal', 'tanggalAkhir', 'siswa'
    ));

    return $pdf->stream('LaporanAbsensiSiswa.pdf');
}
public function perJadwal($id)
{
    $jadwal = Jadwal::with(['mataPelajaran', 'kelas', 'staf'])->findOrFail($id);
    $absensiSiswa = AbsensiSiswa::with('siswa')
        ->where('id_jadwal', $id)
        ->orderBy('tanggal', 'desc')
        ->get();

    return view('info-absensi-siswa.per-jadwalsiswa', compact('jadwal', 'absensiSiswa'));
}
public function rekapPerJadwal(Request $request, $id_jadwal)
{
    $tanggalAkhir = $request->tanggalAkhir ?? AbsensiSiswa::max('tanggal') ?? date("Y-m-d");
    $tanggalAwal = $request->tanggalAwal ?? AbsensiSiswa::min('tanggal') ?? date("Y-m-d");

    // Ambil data jadwal + kelasnya
    $jadwal = Jadwal::with(['kelas', 'mataPelajaran', 'staf'])->findOrFail($id_jadwal);

    // Query absensi per siswa di kelas dari jadwal ini
    $query = AbsensiSiswa::with(['siswa.kelas'])
        ->select(
            'id_siswa',
            DB::raw("SUM(CASE WHEN status_kehadiran_siswa = 'Hadir' THEN 1 ELSE 0 END) as Hadir"),
            DB::raw("SUM(CASE WHEN status_kehadiran_siswa = 'Izin' THEN 1 ELSE 0 END) as Izin"),
            DB::raw("SUM(CASE WHEN status_kehadiran_siswa = 'Sakit' THEN 1 ELSE 0 END) as Sakit"),
            DB::raw("SUM(CASE WHEN status_kehadiran_siswa = 'Alpha' THEN 1 ELSE 0 END) as Alpha")
        )
        ->whereBetween('tanggal', [$tanggalAwal, $tanggalAkhir])
        ->where('id_jadwal', $jadwal->id) // filter jadwal
        ->whereHas('siswa', function ($q) use ($jadwal) {
            $q->where('id_kelas', $jadwal->id_kelas);
        });

    $absensisiswa = $query->groupBy('id_siswa')->get();

    // Susun hasil
    $rekap = [];
    foreach ($absensisiswa as $a) {
        $siswa = $a->siswa;

        if ($siswa) {
            $rekap[] = [
                'siswa' => $siswa,
                'kelas' => $siswa->kelas->nama ?? '-',
                'Hadir' => $a->Hadir,
                'Izin' => $a->Izin,
                'Sakit' => $a->Sakit,
                'Alpha' => $a->Alpha,
            ];
        }
    }


    // Kirim ke view untuk cetak
    $pdf = Pdf::loadView('info-absensi-siswa.per-jadwalSiswa-rekap', compact(
        'rekap', 'tanggalAwal', 'tanggalAkhir', 'jadwal'
    ));

    return $pdf->stream('RekapAbsensiSiswaPerJadwal.pdf');
}





}
