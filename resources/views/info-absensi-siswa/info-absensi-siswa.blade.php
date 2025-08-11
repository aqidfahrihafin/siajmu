@extends('master')

@section('navigation')
@endsection

@section('content')
<div class="row justify-content-center">
  <!-- Kolom Kiri: Tabel Data -->
  <div class="col-lg-8 mb-4">
    <div class="card shadow border-0 rounded-4">
      <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h5 class="card-title fw-bold text-primary m-0">
            <i class="ri-user-follow-line me-2"></i> Informasi Absensi Siswa
          </h5>
          <div class="d-flex gap-2">
            <!-- Tombol Cetak -->
            <form id="cetak-form" method="POST" action="{{ route('info-absensi-siswa-cetak') }}" target="_blank" class="m-0">
              @csrf
              <input type="hidden" name="tanggalAwal" id="tanggalAwalCetak">
              <input type="hidden" name="tanggalAkhir" id="tanggalAkhirCetak">
              <input type="hidden" name="id_siswa" id="id_siswaCetak">
              <input type="hidden" name="id_kelas" id="id_kelasCetak">
              <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill" onclick="cetakData('absensi_siswa/filter', 'AbsensiSiswa')">
                <i class="ri-printer-line me-1"></i> Cetak
              </button>
            </form>

            <!-- Tombol Rekap -->
            <form id="rekap-form" method="POST" action="{{ route('info-absensi-siswa-rekap') }}" class="m-0">
              @csrf
              <input type="hidden" name="tanggalAwal" id="tanggalAwalRekap">
              <input type="hidden" name="tanggalAkhir" id="tanggalAkhirRekap">
              <input type="hidden" name="id_siswa" id="id_siswaRekap">
              <input type="hidden" name="id_kelas" id="id_kelasRekap">
              <button type="button" class="btn btn-info btn-sm text-white rounded-pill" onclick="rekapData('absensi_siswa/filter', 'AbsensiSiswa')">
                <i class="ri-file-chart-line me-1"></i> Rekap
              </button>
            </form>
          </div>
        </div>

        <!-- Tabel Absensi -->
        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead class="table-light">
              <tr>
                <th>#</th>
                <th>Nama</th>
                <th>Kelas</th>                  
                <th>Tanggal</th>
                <th>Keterangan</th>
              </tr>
            </thead>
            <tbody id="table-data">
              @include('info-absensi-siswa.panel-detil-siswa')
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Kolom Kanan: Filter -->
  <div class="col-lg-4">
    <div class="card shadow-sm border-0 rounded-4">
      <div class="card-body p-4">
        <h5 class="card-title fw-semibold text-secondary mb-3">
          <i class="ri-filter-line me-2"></i> Filter Data
        </h5>

        <div class="mb-3">
          <label class="form-label">Tanggal Awal</label>
          <input type="date" class="form-control" id="tanggalAwal" name="tanggalAwal">
        </div>

        <div class="mb-3">
          <label class="form-label">Tanggal Akhir</label>
          <input type="date" class="form-control" id="tanggalAkhir" name="tanggalAkhir">
        </div>

        <div class="mb-3">
          <label class="form-label">Siswa</label>
          <select class="js-example-basic-single form-control" name="id_siswa" id="id_siswa">
            <option value="">-- Pilih Siswa --</option>
            @foreach($datasiswa as $siswa)
              <option value="{{ $siswa->id }}">{{ $siswa->nama }}</option>
            @endforeach
          </select>
        </div>

        <div class="mb-4">
          <label class="form-label">Kelas</label>
          <select name="id_kelas" id="id_kelas" class="js-example-basic-single form-control">
            <option value="">-- Pilih Kelas --</option>
            @foreach($datakelas as $kelas)
              <option value="{{ $kelas->id }}">{{ $kelas->nama }}</option>
            @endforeach
          </select>
        </div>

        <button type="button" class="btn btn-primary w-100 rounded-pill" onclick="prosesFilterSiswa('{{ csrf_token() }}', 'absensi-siswa/filter', 'AbsensiSiswa')">
          <i class="ri-search-line me-1"></i> Filter
        </button>
      </div>
    </div>
  </div>
</div>
@endsection
