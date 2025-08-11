<html>
<head>
	<meta name="viewport" content="width=device-width,initial-scale=1.0"/>
	<style type="text/css">
		body {
			font-family: "Lucida Sans Unicode", "Lucida Grande", "Segoe Ui";
		}

		/* Table */
		table {
			margin: auto;
			font-family: "Lucida Sans Unicode", "Lucida Grande", "Segoe Ui";
			font-size: 12px;
            width: 100%;
		}
		.demo-table {
			border-collapse: collapse;
			font-size: 13px;
		}
		.demo-table th,
		.demo-table td {
			border-bottom: 1px solid #e1edff;
			border-left: 1px solid #e1edff;
			padding: 7px 15px;
		}
		.demo-table th,
		.demo-table td:last-child {
			border-right: 1px solid #000002ff;
            border-top: 1px solid #000002ff;
		}
		.demo-table td:first-child {
			border-top: 1px solid #000002ff;
		}
		.demo-table td:last-child{
			border-bottom: 1px solid #000002ff;
		}
		caption {
			caption-side: top;
			margin-bottom: 10px;
		}

		/* Table Header */
		.demo-table thead th {
			background-color: #f5f5f5ff;
			color: #030000ff;
			border-color: #030303ff !important;
			text-transform: uppercase;
		}

		/* Table Body */
		.demo-table tbody td {
			color: #353535;
		}

		.demo-table tbody tr:nth-child(odd) td {
			background-color: #f4fbff;
		}
		.demo-table tbody tr:hover th,
		.demo-table tbody tr:hover td {
			background-color: #ffffa2;
			border-color: #ffff0f;
			transition: all .2s;
		}
	</style>
	<title>SiAjMu - Cetak</title>
</head>
<body>
  @if($guru != "")
  <div style="text-align: center; font-family: Arial, Helvetica, sans-serif; margin-top: -20px;">
    <strong style="font-size: 18px;">Laporan Absensi Jurnal Guru</strong><br>
    <strong style="font-size: 16px;">MI Miftahul Ulum</strong><br>
    <span style="font-size: 14px;">Sasar, Kapedi, Bluto, Sumenep</span><br>
    <span style="font-size: 14px;">Jl LPI Miftahul Ulum Kapedi, 69466</span><br>
	<hr style="border: 2px solid black; margin: 4px 0 1px 0;">
	<hr style="border: 1px solid black; margin-top: 0;">

    <div style="margin-top: 10px; font-size: 14px;">
        Periode {{ date("d F Y", strtotime($tanggalAwal)) }} - {{ date("d F Y", strtotime($tanggalAkhir)) }}
    </div>
</div>

	<table class="demo-table responsive" >
		<thead>
        <tr>
            <th scope="col">Nama</th>
            <th scope="col">Tanggal</th>
            <th scope="col">Keterangan</th>
            <th scope="col">Pokok Pembahasan</th>
        </tr>
		</thead>
    <tbody>
        @foreach($data as $value)
            <tr>
                <th scope="row">{{ $value->jadwal->staf->nama }}</th>
			    <th>{{ date("d F Y", strtotime($value->tanggal)) }}</th>
			    <th>{{ $value->status_kehadiran}}</th>
			    <th>{{ $value->pokok_pembahasan}}</th>
	        </tr>
         @endforeach
    </tbody>
  @else
 <div style="text-align: center; font-family: Arial, Helvetica, sans-serif; margin-top: -20px;">
    <strong style="font-size: 18px;">Laporan Absensi Jurnal Guru</strong><br>
    <strong style="font-size: 16px;">MI Miftahul Ulum</strong><br>
    <span style="font-size: 14px;">Sasar, Kapedi, Bluto, Sumenep</span><br>
    <span style="font-size: 14px;">Jl LPI Miftahul Ulum Kapedi, 69466</span><br>
	<hr style="border: 2px solid black; margin: 4px 0 1px 0;">
	<hr style="border: 1px solid black; margin-top: 0;">

    <div style="margin-top: 10px; font-size: 14px;">
        Periode {{ date("d F Y", strtotime($tanggalAwal)) }} - {{ date("d F Y", strtotime($tanggalAkhir)) }}
    </div>
</div>

	<table class="demo-table responsive" >
		<thead>
        <tr>
            <th scope="col">Nama</th>
            <th scope="col">Tanggal</th>
            <th scope="col">Keterangan</th>
            <th scope="col">Pokok Pembahasan</th>
        </tr>
		</thead>
    <tbody>
        @foreach($data as $value)
            <tr>
                <th scope="row">{{ $value->jadwal->staf->nama }}</th>
			    <th>{{ date("d F Y", strtotime($value->tanggal)) }}</th>
			    <th>{{ $value->status_kehadiran}}</th>
			    <th>{{ $value->pokok_pembahasan}}</th>
	        </tr>
         @endforeach
    </tbody>
  @endif
  
</table>
