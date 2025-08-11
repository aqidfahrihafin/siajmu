<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\DataOption;

class InfoHonorController extends Controller
{
    public function index()
    {
        $rateGaji = DataOption::where('entity', 'rate_gaji')->value('nama');


        $tanggalAkhir = date("Y-m-d");
        $tanggalAwal = date("Y-m-d", strtotime("-3 months", strtotime($tanggalAkhir)));

        $data = DB::table('absensi as a')
            ->join('jadwal as j', 'a.id_jadwal', '=', 'j.id')
            ->join('staf as s', 'j.id_guru', '=', 's.id')
            ->select(
                's.id as id_guru',
                's.nama as nama_guru',
                DB::raw("COUNT(a.id) as jumlah_kehadiran")
            )
            ->whereBetween('a.tanggal', [$tanggalAwal, $tanggalAkhir])
            ->groupBy('s.id', 's.nama')
            ->get();

        foreach ($data as $item) {
            $item->rate_gaji = $rateGaji;
            $item->total_honor = $item->jumlah_kehadiran * $rateGaji;
        }

        return view('info-honor.info-honor', compact('data', 'tanggalAwal', 'tanggalAkhir', 'rateGaji'));
    }

    public function perbaruiData(Request $request)
    {
        $rateGaji = DataOption::where('entity', 'rate_gaji')->value('nama');

        $tanggalAkhir = $request->tanggalAkhir ?? date("Y-m-d");
        $tanggalAwal = $request->tanggalAwal ?? date("Y-m-d", strtotime("-3 months", strtotime($tanggalAkhir)));

        $data = DB::table('absensi as a')
            ->join('jadwal as j', 'a.id_jadwal', '=', 'j.id')
            ->join('staf as s', 'j.id_guru', '=', 's.id')
            ->select(
                's.id as id_guru',
                's.nama as nama_guru',
                DB::raw("COUNT(a.id) as jumlah_kehadiran")
            )
            ->whereBetween('a.tanggal', [$tanggalAwal, $tanggalAkhir])
            ->groupBy('s.id', 's.nama')
            ->get();

        foreach ($data as $item) {
            $item->rate_gaji = $rateGaji;
            $item->total_honor = $item->jumlah_kehadiran * $rateGaji;
        }

        if ($request->cetak == "Yes") {
            $pdf = Pdf::loadView('info-honor.info-honor-cetak', compact('data', 'tanggalAwal', 'tanggalAkhir', 'rateGaji'));
            return $pdf->stream('LaporanHonor.pdf');
        } else {
            return view('info-honor.panel-detil', compact('data', 'tanggalAwal', 'tanggalAkhir', 'rateGaji'));
        }
    }

    public function cetakData(Request $request)
    {
        $rateGaji = DataOption::where('entity', 'rate_gaji')->value('nama');

        $tanggalAkhir = $request->tanggalAkhir ?? date("Y-m-d");
        $tanggalAwal = $request->tanggalAwal ?? date("Y-m-d", strtotime("-3 months", strtotime($tanggalAkhir)));

        $data = DB::table('absensi as a')
            ->join('jadwal as j', 'a.id_jadwal', '=', 'j.id')
            ->join('staf as s', 'j.id_guru', '=', 's.id')
            ->select(
                's.id as id_guru',
                's.nama as nama_guru',
                DB::raw("COUNT(a.id) as jumlah_kehadiran")
            )
            ->whereBetween('a.tanggal', [$tanggalAwal, $tanggalAkhir])
            ->groupBy('s.id', 's.nama')
            ->get();

        foreach ($data as $item) {
            $item->rate_gaji = $rateGaji;
            $item->total_honor = $item->jumlah_kehadiran * $rateGaji;
        }

        $pdf = Pdf::loadView('info-honor.info-honor-cetak', compact('data', 'tanggalAwal', 'tanggalAkhir', 'rateGaji'));
        return $pdf->stream('LaporanHonor.pdf');
    }
}
