@extends('master')

@section('content')
<div class="container">
    <h4 class="mb-4">
        Absensi Siswa - {{ $jadwal->mataPelajaran->nama }}  
        (Kelas {{ $jadwal->kelas->nama }} - {{ $jadwal->staf->nama }})
    </h4>
<div class="mb-3">
    <a href="{{ route('info-absensi-siswa-perjadwal-rekap', $jadwal->id) }}" 
       class="btn btn-primary" target="_blank">
        <i class="fa fa-print"></i> Rekap
    </a>
</div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="thead-dark">
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Nama Siswa</th>
                    <th>Status Kehadiran</th>
                </tr>
            </thead>
            <tbody>
                @if(isset($absensiSiswa) && $absensiSiswa->count() > 0)
                    @php $no = 1; @endphp
                    @foreach($absensiSiswa as $value)
                        <tr>
                            <td>{{ $no++ }}</td>
                            <td>{{ \Carbon\Carbon::parse($value->tanggal)->format('d M Y') }}</td>
                            <td>{{ $value->siswa ? $value->siswa->nama : '-' }}</td>
                            <td>{{ $value->status_kehadiran_siswa }}</td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="4" class="text-center">
                            Tidak ada data absensi untuk jadwal ini.
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection
