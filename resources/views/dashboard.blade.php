@extends('master')

@section('navigation')
@endsection

@section('content')
@php
    $role = Auth::user()->role;

    // PRIORITASKAN HARI INI DI PALING ATAS
    $data = collect($data)->sortByDesc(function ($jadwals, $hari) use ($hariIni) {
        return $hari === $hariIni;
    });
@endphp

@if(Auth::user() != null && $role == 'Guru')
<section class="section">
  <div class="row align-items-start">
    @foreach($data as $hari => $jadwals)
      <div class="col-12 mb-2">
        <h5 class="fw-bold text-primary">
          <i class="ri-calendar-line me-1"></i>{{ $hari }}
        </h5>
      </div>

      @foreach($jadwals as $value)
      <div class="col-lg-3 mb-4" id="item-{{ $value->id }}">
        <div class="card shadow-sm border-0 rounded-4 h-100
            {{ $hariIni == $value->hari ? 'border border-success' : '' }}">

          <div class="card-body">
            <h5 class="card-title fw-bold text-dark">
              {{ $value->matapelajaran->nama }}
            </h5>

            {{-- JAM PELAJARAN --}}
            <span class="badge bg-success-subtle text-success mb-2">
              🕒 {{ date('H:i', strtotime($value->jam_mulai)) }} -
              {{ date('H:i', strtotime($value->jam_selesai)) }}
            </span>

            <p class="mb-1 text-muted mt-2">
              Kelas: {{ $value->kelas->nama }}
            </p>
            <p class="mb-0 text-muted">
              Pengajar: {{ $value->staf->nama }}
            </p>
          </div>

          {{-- Footer (aksi) --}}
          @if ($hariIni == $value->hari)
          <div class="card-footer d-flex flex-column gap-2">
            <a type="button" class="btn btn-outline-primary rounded-pill w-100"
              onclick="editData('{{ csrf_token() }}', '{{ $value->id }}', 'akademik/jadwal/rekam-absensi', '#modal-absensi-content')">
              <i class="ri-check-fill me-1"></i> Absen Guru
            </a>

            <a type="button" class="btn btn-outline-success rounded-pill w-100"
              onclick="editData('{{ csrf_token() }}', '{{ $value->id }}', 'akademik/jadwal/rekam-absensi-siswa', '#modal-siswa-content2', 'GET')">
              <i class="bi bi-people-fill me-1"></i> Absen Siswa
            </a>
          </div>
          @endif

          {{-- Lihat laporan absensi --}}
          <div class="card-footer bg-light d-flex flex-column gap-2 border-0">
            <a href="{{ route('info-absensi-perjadwal', $value->id) }}"
               class="btn btn-sm btn-soft-success w-100">
              <i class="ri-book-read-line me-1"></i> Lihat Data Absensi
            </a>
            <a href="{{ route('info-absensi-siswa-perjadwal', $value->id) }}"
               class="btn btn-sm btn-soft-info text-white w-100">
              <i class="ri-user-follow-line me-1"></i> Lihat Absensi Siswa
            </a>
          </div>

        </div>
      </div>
      @endforeach
    @endforeach
  </div>

  <!-- Modal Absensi Guru -->
  <div class="modal fade" id="verticalycentered" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content shadow rounded-4">
        <div class="modal-header">
          <h5 class="modal-title">Form Rekam Absensi</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body" id="modal-absensi-content"></div>
      </div>
    </div>
  </div>

  <!-- Modal Absensi Siswa -->
  <div class="modal fade" id="modal-siswa" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content shadow rounded-4">
        <div class="modal-header">
          <h5 class="modal-title">Form Rekam Absensi Siswa</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body" id="modal-siswa-content2"></div>
      </div>
    </div>
  </div>
</section>

@elseif(in_array($role, ['Admin', 'Kepala Sekolah', 'Bendahara']))
{{-- BAGIAN ADMIN TIDAK DIUBAH SAMA SEKALI --}}
<section class="section dashboard">
  {{-- … --}}
</section>
@endif
@endsection
