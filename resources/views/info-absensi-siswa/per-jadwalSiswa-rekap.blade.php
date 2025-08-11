{{-- resources/views/info-absensi-siswa-rekap-perjadwal.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Rekap Absensi Siswa Per Jadwal</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            margin: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid black;
            padding: 6px;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-transform: uppercase;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .kop {
            text-align: center;
            line-height: 1.4;
            margin-bottom: 10px;
        }
        .periode {
            text-align: center;
            font-size: 13px;
            margin-top: 10px;
        }
        .detail {
    margin-top: 10px;
    font-size: 13px;
    text-align: left; /* Rata kiri */
    line-height: 1.4;
}

    </style>
</head>
<body>
    <div class="kop">
	<strong style="font-size: 16px;">Rekap Absensi Siswa</strong><br>
	<strong style="font-size: 14px;">MI Miftahul Ulum</strong><br>
	<span>Sasar, Kapedi, Bluto, Sumenep</span><br>
	<span>Jl LPI Miftahul Ulum Kapedi, 69466</span><br>
	<hr style="border: 2px solid black;">
	<hr>
<div class="detail">
    <div><strong>Mata Pelajaran:</strong> {{ $jadwal->mataPelajaran->nama }}</div>
    <div><strong>Kelas:</strong> {{ $jadwal->kelas->nama }}</div>
    <div><strong>Guru:</strong> {{ $jadwal->staf->nama }}</div>
    <div><strong>Periode:</strong> {{ \Carbon\Carbon::parse($tanggalAwal)->format('d M Y') }} - {{ \Carbon\Carbon::parse($tanggalAkhir)->format('d M Y') }}</div>
</div>


    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Hadir</th>
                <th>Izin</th>
                <th>Sakit</th>
                <th>Alpha</th>
            </tr>
        </thead>
        <tbody>
            @if(count($rekap) > 0)
                @php $no = 1; @endphp
                @foreach($rekap as $data)
                    <tr>
                        <td>{{ $no++ }}</td>
                        <td style="text-align: left;">{{ $data['siswa']->nama }}</td>
                        <td>{{ $data['kelas'] }}</td>
                        <td>{{ $data['Hadir'] }}</td>
                        <td>{{ $data['Izin'] }}</td>
                        <td>{{ $data['Sakit'] }}</td>
                        <td>{{ $data['Alpha'] }}</td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="7" style="text-align: center;">Tidak ada data absensi pada periode ini.</td>
                </tr>
            @endif
        </tbody>
    </table>
</body>
</html>
