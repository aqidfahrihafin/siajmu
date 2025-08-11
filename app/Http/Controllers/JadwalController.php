<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\Staf;
use App\Models\DataOption;
use App\Models\Absensi;
use App\Models\Siswa;
use App\Models\AbsensiSiswa;
use Auth;
use Carbon\Carbon;

class JadwalController extends Controller
{

    public function index()
    {
    $data = Jadwal::with(['matapelajaran', 'kelas', 'staf'])
        ->withCount([
            'absensi as jumlah_absensi_guru',
            'absensiSiswa as jumlah_absensi_siswa'
        ])
            ->orderByRaw("FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu')")
            ->orderBy('jam_mulai', 'asc')
            ->get();

        $hariIni = Carbon::now()->locale('id')->dayName;

    return view('jadwal.jadwal', compact('data', 'hariIni'));
    }


    public function tambah()
    {
        $dataMataPelajaran = MataPelajaran::all();
        $dataKelas = Kelas::all();
        $dataGuru = Staf::where('id_jabatan', 2)->get();
        $dataHari = DataOption::where('entity', '=', 'Hari')->get();
        $dataJenis = DataOption::where('entity', '=', 'Jenis Jadwal')->get();
        return view('jadwal.tambah', compact('dataMataPelajaran', 'dataKelas', 'dataGuru', 'dataHari', 'dataJenis'));
    }

    public function simpan(Request $request)
    {
        $data = $request->except('_token', 'submit');
        Jadwal::create($data);
        return redirect('akademik/jadwal');
    }

    public function edit($id)
    {
        $data = Jadwal::findOrFail($id);
        $dataMataPelajaran = MataPelajaran::all();
        $dataKelas = Kelas::all();
        $dataGuru = Staf::where('id_jabatan', 2)->get();
        $dataHari = DataOption::where('entity', '=', 'Hari')->get();
        $dataJenis = DataOption::where('entity', '=', 'Jenis Jadwal')->get();
        return view('jadwal.edit', compact('data', 'dataMataPelajaran', 'dataKelas', 'dataGuru', 'dataHari', 'dataJenis'));
    }

    public function update(Request $request, $id)
    {
        $data = Jadwal::findOrFail($id);
        $data->id_mata_pelajaran = $request->id_mata_pelajaran;
        $data->id_kelas = $request->id_kelas;
        $data->id_guru = $request->id_guru;
        $data->hari = $request->hari;
        $data->jam_mulai = $request->jam_mulai;
        $data->jam_selesai = $request->jam_selesai;
        $data->jenis = $request->jenis;
        $data->save();

        return redirect('akademik/jadwal');
    }
    

  public function rekamAbsensi(Request $request)
{
    date_default_timezone_set('Asia/Jakarta');
    $time = date("H:i");
    $data = Jadwal::findOrFail($request->id);

    // Validasi waktu absensi (pastikan logika benar)
    // Biasanya jam pelajaran dimulai jam_mulai <= time <= jam_selesai
    if ($time < $data->jam_mulai || $time > $data->jam_selesai) {
        return response()->json([
            'status' => 'error',
            'message' => "Maaf, absensi hanya bisa dilakukan antara jam {$data->jam_mulai} sampai {$data->jam_selesai}."
        ], 400);  // <-- penting, kode status harus 400 atau selain 2xx
    }

    $html = view('jadwal.absensi', compact('data'))->render();

    return response()->json([
        'status' => 'success',
        'html' => $html,
    ]);
}

    
    

    
    public function simpanAbsensi(Request $request)
    {
        date_default_timezone_set('Asia/Jakarta');
        $date = date("Y-m-d");
        $time = date("H:i");

        $data = Jadwal::findOrFail($request->id);

       
    // Cek apakah validasi IP diaktifkan
    $validasiAktif = DataOption::where('entity', 'Status Validasi Sistem')->value('nama'); // diambil dari hidden input "statusValidasi"

    if ($validasiAktif === 'IP') {
        $isValidasiDiaktifkan = DataOption::where('entity', 'aktifkan_validasi')->value('nama');

        if ($isValidasiDiaktifkan == 1) {
            $userIP = $request->ip(); // Ambil IP pengguna
            $validIP = DataOption::where('entity', 'IP Valid')->value('nama');
            $daftarIP = array_map('trim', explode(',', $validIP));

            if (!in_array($userIP, $daftarIP)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Maaf, Anda hanya dapat melakukan absensi siswa jika terhubung ke jaringan yang valid.'
                ], 400);
            }
        }
    }
    


        // Cek apakah sudah absen hari ini
        $sudahAbsen = Absensi::where('id_jadwal', $data->id)
            ->where('tanggal', $date)
            ->exists();

        if ($sudahAbsen) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda sudah melakukan absen hari ini.'
            ], 400);
        }

        // Simpan absensi
        $absensi = new Absensi();
        $absensi->id_jadwal = $data->id;
        $absensi->tanggal = $date;
        $absensi->status_kehadiran = "Hadir";
        $absensi->pokok_pembahasan = $request->pokok_pembahasan ?? '-';
        $absensi->ip_address = $request->ip();
        $absensi->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Absen berhasil dilakukan.'
        ]);
    }


        //public function rekamAbsensiSiswa($id)
        //{
            //$jadwal = Jadwal::with('kelas')->findOrFail($id);
            
            //$siswa = Siswa::where('id_kelas', $jadwal->id_kelas)->get();

            //return view('jadwal.AbsensiSiswa', compact('jadwal', 'siswa'));

       // }
public function rekamAbsensiSiswa($id)
{
    date_default_timezone_set('Asia/Jakarta');
    $time = date("H:i");

    $jadwal = Jadwal::with('kelas')->findOrFail($id);

    if ($time < $jadwal->jam_mulai || $time > $jadwal->jam_selesai) {
        return response()->json([
            'status' => 'error',
            'message' => "Absensi hanya dapat dilakukan antara jam {$jadwal->jam_mulai} sampai {$jadwal->jam_selesai}"
        ], 400);
    }

    $siswa = Siswa::where('id_kelas', $jadwal->id_kelas)->get();

    $html = view('jadwal.AbsensiSiswa', compact('jadwal', 'siswa'))->render();

    return response()->json([
        'status' => 'success',
        'html' => $html,
    ]);
}


    public function simpanAbsensiSiswa(Request $request)
{
    date_default_timezone_set('Asia/Jakarta');
    $date = date("Y-m-d");
    $time = date("H:i");

    $jadwalId = $request->input('id');
    $absensiData = $request->input('status_kehadiran_siswa'); // array: [id_siswa => status];

    // Cari data jadwal
    $jadwal = Jadwal::findOrFail($jadwalId);

    // Validasi waktu absensi
   // if ($time < $jadwal->jam_mulai || $time > $jadwal->jam_selesai) {
      //  return response()->json([
          //  'status' => 'error',
          //  'message' => "Maaf, Anda hanya dapat melakukan absen saat jam pelajaran berlangsung, yaitu dari {$jadwal->jam_mulai} hingga {$jadwal->jam_selesai}."
        //], 400);
   // }
// Cek apakah validasi IP diaktifkan
$validasiAktif = DataOption::where('entity', 'Status Validasi Sistem')->value('nama'); // diambil dari hidden input "statusValidasi"

if ($validasiAktif === 'IP') {
    $isValidasiDiaktifkan = DataOption::where('entity', 'aktifkan_validasi')->value('nama');

    if ($isValidasiDiaktifkan == 1) {
        $userIP = $request->ip(); // Ambil IP pengguna
        $validIP = DataOption::where('entity', 'IP Valid')->value('nama');
        $daftarIP = array_map('trim', explode(',', $validIP));

        if (!in_array($userIP, $daftarIP)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Maaf, Anda hanya dapat melakukan absensi siswa jika terhubung ke jaringan yang valid.'
            ], 400);
        }
    }
}

    $absensiData = $request->input('status_kehadiran_siswa');

    // Jika datang sebagai string JSON, decode dulu
    if (is_string($absensiData)) {
        $absensiData = json_decode($absensiData, true);
    }

    // Validasi array
    if (!is_array($absensiData)) {
        return response()->json([
            'status' => 'error',
            'message' => 'Data absensi tidak valid atau kosong.'
        ], 400);
    }

    // Simpan absensi tiap siswa
    foreach ($absensiData as $id_siswa => $status) {
        $absen = new AbsensiSiswa();
        $absen->id_jadwal = $jadwalId;
        $absen->id_siswa = $id_siswa;
        $absen->tanggal = $date;
        $absen->status_kehadiran_siswa = $status;
        $absen->ip_address = $request->ip(); // simpan IP client
        $absen->save();
    }

    return response()->json([
        'status' => 'success',
        'message' => 'Absensi siswa berhasil disimpan.'
    ]);
}


    public function rekapData(Request $request)
    {
        $tanggalAkhir = $request->tanggalAkhir ?? date("Y-m-d");
        $tanggalAwal = $request->tanggalAwal ?? date("Y-m-d", strtotime("-3 months", strtotime($tanggalAkhir)));

        $id_siswa = $request->id_siswa;
        $id_kelas = $request->id_kelas;

        $query = AbsensiSiswa::with('siswa.kelas')
            ->select(
                'id_siswa',
                DB::raw("SUM(CASE WHEN status_kehadiran_siswa = 'hadir' THEN 1 ELSE 0 END) as Hadir"),
                DB::raw("SUM(CASE WHEN status_kehadiran_siswa = 'izin' THEN 1 ELSE 0 END) as Izin"),
                DB::raw("SUM(CASE WHEN status_kehadiran_siswa = 'sakit' THEN 1 ELSE 0 END) as Sakit"),
                DB::raw("SUM(CASE WHEN status_kehadiran_siswa = 'alpha' THEN 1 ELSE 0 END) as Alpha")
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

        // Buat array dengan data siswa + hitungan
        $rekap = [];
        foreach ($absensisiswa as $a) {
            $siswa = $a->siswa;
            $rekap[] = [
                'siswa' => $siswa,
                'Hadir' => $a->Hadir,
                'Izin' => $a->Izin,
                'Sakit' => $a->Sakit,
                'Alpha' => $a->Alpha,
            ];
        }

        // Gunakan $rekap bukan $data, dan hapus $siswa karena tidak didefinisikan
        $pdf = Pdf::loadView('info-absensi-siswa.info-absensi-siswa-rekap', compact(
            'rekap', 'tanggalAwal', 'tanggalAkhir'
        ));

        return $pdf->stream('RekapAbsensiSiswa.pdf');
    }
public function infoAbsensiPerJadwal($id)
{
    // Ambil jadwal beserta relasi guru
    $jadwal = Jadwal::with('mataPelajaran', 'kelas', 'staf', 'absensi')
        ->findOrFail($id);

    // Ambil absensi guru berdasarkan jadwal
    $absensi = Absensi::where('id_jadwal', $id)
        ->orderBy('tanggal', 'desc')
        ->get();

    return view('jadwal.absensi', compact('jadwal', 'absensi'));
}

public function infoAbsensiSiswaPerJadwal($id)
{
    // Ambil jadwal beserta relasi siswa
    $jadwal = Jadwal::with('mataPelajaran', 'kelas', 'staf', 'absensiSiswa')
        ->findOrFail($id);

    // Ambil absensi siswa berdasarkan jadwal
    $absensiSiswa = AbsensiSiswa::where('id_jadwal', $id)
        ->orderBy('tanggal', 'desc')
        ->get();

    return view('jadwal.absensi_siswa', compact('jadwal', 'absensiSiswa'));
}


        public function delete(Request $request)
        {
            $data = Jadwal::findOrFail($request->id);
            $data->delete();
            return redirect('akademik/jadwal');
        }

        private function haversine($lat1, $lng1, $lat2, $lng2)
        {
            $earthRadius = 6371;
            $latDelta = deg2rad($lat2 - $lat1);
            $lngDelta = deg2rad($lng2 - $lng1);

            $a = sin($latDelta / 2) * sin($latDelta / 2) +
                cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
                sin($lngDelta / 2) * sin($lngDelta / 2);
            $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
            $distance = $earthRadius * $c;

            return $distance;
        }
    }
