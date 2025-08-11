@extends('master')

@section('navigation')
@endsection

@section('content')
<div class="row justify-content-center">
  <!-- Kolom Kiri -->
  <div class="col-lg-8 mb-4">
    <div class="card shadow-lg border-0 rounded-4">
      <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h5 class="card-title fw-bold text-primary m-0">
            <i class="ri-book-read-line me-2"></i> Informasi Jurnal Guru
          </h5>
          <form id="cetak-form" method="POST" action="{{ route('info-absensi-cetak') }}" target="_blank" class="m-0">
            @csrf
            <input type="hidden" name="tanggalAwal" id="tanggalAwalCetak">
            <input type="hidden" name="tanggalAkhir" id="tanggalAkhirCetak">
            <input type="hidden" name="idguru" id="idguruCetak">
            <button type="button" class="btn btn-outline-secondary rounded-pill btn-sm" onclick="cetakData('absensi/filter', 'Absensi')">
              <i class="ri-printer-line me-1"></i> Cetak
            </button>
          </form>
        </div>

        <div class="table-responsive">
          <table class="table table-hover table-borderless align-middle">
            <thead class="table-light">
              <tr>
                <th>#</th>
                <th>Nama</th>
                <th>Tanggal</th>
                <th>Keterangan</th>
              </tr>
            </thead>
            <tbody id="table-data">
              @include('info-absensi.panel-detil')
            </tbody>
          </table>
        </div>

      </div>
    </div>
  </div>

  <!-- Kolom Kanan -->
  <div class="col-lg-4">
    <div class="card shadow-sm border-0 rounded-4">
      <div class="card-body p-4">
        <h5 class="card-title fw-semibold text-secondary mb-3">
          <i class="ri-filter-line me-2"></i> Filter Data
        </h5>

        <div class="mb-3">
          <label class="form-label">Tanggal Awal</label>
          <input type="date" class="form-control" name="tanggalAwal" id="tanggalAwal">
        </div>

        <div class="mb-3">
          <label class="form-label">Tanggal Akhir</label>
          <input type="date" class="form-control" name="tanggalAkhir" id="tanggalAkhir">
        </div>

        <div class="mb-4">
          <label class="form-label">Guru</label>
          <select class="form-select js-example-basic-single" name="idguru" id="idguru">
            <option value="">Pilih Guru</option>
            @foreach($dataGuru as $value)
            <option value="{{ $value->id }}">{{ $value->nama }}</option>
            @endforeach
          </select>
        </div>

        <button type="button" class="btn btn-primary w-100 rounded-pill" onclick="prosesFilter('{{csrf_token()}}', 'absensi/filter', 'Absensi')">
          <i class="ri-search-line me-1"></i> Filter
        </button>
      </div>
    </div>
  </div>
</div>
@endsection
