<!DOCTYPE html>
<html>
<head>
	<meta charset="UTF-8">
	<title>SiAjMu - Rekap Absensi Siswa</title>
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
		.kop hr {
			border: 1px solid black;
			margin: 2px 0;
		}
		.periode {
			text-align: center;
			font-size: 13px;
			margin-top: 10px;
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
</div>

<div class="periode">
	Periode: {{ \Carbon\Carbon::parse($tanggalAwal)->translatedFormat('d F Y') }}
	- {{ \Carbon\Carbon::parse($tanggalAkhir)->translatedFormat('d F Y') }}
</div>
@if($id_kelas)
  <p><strong>Kelas:</strong> {{ \App\Models\Kelas::find($id_kelas)->nama ?? '-' }}</p>
@endif

@if($id_siswa)
  <p><strong>Nama Siswa:</strong> {{ \App\Models\Siswa::find($id_siswa)->nama ?? '-' }}</p>
@endif

<table>
	<thead>
		<tr>
			<th>Nama Siswa</th>
			<th>Kelas</th>
			<th>Hadir</th>
			<th>Izin</th>
			<th>Sakit</th>
			<th>Alpha</th>
		</tr>
	</thead>
	<tbody>
		@forelse ($rekap as $item)
			<tr>
				<td>{{ $item['siswa']->nama }}</td>
				<td>{{ $item['siswa']->kelas->nama ?? '-' }}</td>
				<td>{{ $item['Hadir'] }}</td>
				<td>{{ $item['Izin'] }}</td>
				<td>{{ $item['Sakit'] }}</td>
				<td>{{ $item['Alpha'] }}</td>
			</tr>
		@empty
			<tr>
				<td colspan="6">Tidak ada data absensi.</td>
			</tr>
		@endforelse
	</tbody>
</table>

</body>
</html>
