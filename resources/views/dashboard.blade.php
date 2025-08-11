@extends('master')

@section('navigation')
@endsection

@section('content')
@php
    $role = Auth::user()->role;
@endphp

@if(Auth::user() != null && $role == 'Guru')
<section class="section">
  <div class="row align-items-start">
    @foreach($data as $hari => $jadwals)
      <div class="col-12 mb-2">
        <h5 class="fw-bold text-primary"><i class="ri-calendar-line me-1"></i>{{ $hari }}</h5>
      </div>
      @foreach($jadwals as $value)
      <div class="col-lg-3 mb-4" id="item-{{ $value->id }}">
        <div class="card shadow-lg border-0 rounded-4">
          <div class="card-header fw-semibold text-secondary small">
            {{ $value->hari }}, {{ date('H:i', strtotime($value->jam_mulai)) }} - {{ date('H:i', strtotime($value->jam_selesai)) }}
          </div>
          <div class="card-body">
            <h5 class="card-title fw-bold text-dark">{{ $value->matapelajaran->nama }}</h5>
            <p class="mb-1 text-muted">Kelas: {{ $value->kelas->nama }}</p>
            <p class="mb-0 text-muted">Pengajar: {{ $value->staf->nama }}</p>
          </div>
          @if ($hariIni == $value->hari)
          <div class="card-footer d-flex flex-wrap align-items-center gap-2">
            <a type="button" class="btn btn-outline-primary rounded-pill px-4 py-2 shadow-sm"
              
              onclick="editData('{{ csrf_token() }}', '{{ $value->id }}', 'akademik/jadwal/rekam-absensi', '#modal-absensi-content')">
              <i class="ri-check-fill me-1"></i> Absen Guru
            </a>

            <a type="button" class="btn btn-outline-success rounded-pill px-4 py-2 shadow-sm"
              onclick="editData('{{ csrf_token() }}', '{{ $value->id }}', 'akademik/jadwal/rekam-absensi-siswa', '#modal-siswa-content2', 'GET')">
              <i class="bi bi-people-fill me-1"></i> Absen Siswa
            </a>
          </div>
        @endif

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
        <div class="modal-body" id="modal-absensi-content">
        </div>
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
        <div class="modal-body" id="modal-siswa-content2">
        </div>
      </div>
    </div>
  </div>
</section>

@elseif(in_array($role, ['Admin', 'Kepala Sekolah', 'Bendahara']))
<section class="section dashboard">
  <div class="row">
    <div class="col-lg-12">
      <div class="row">

        {{-- Statistik hanya untuk Admin & Kepala Sekolah --}}
        @if(in_array($role, ['Admin', 'Kepala Sekolah']))
        @php
          $cards = [
            ['title' => 'Kelas', 'icon' => 'bi-mortarboard', 'value' => $totalKelas],
            ['title' => 'Siswa', 'icon' => 'bi-people', 'value' => $totalsiswa],
            ['title' => 'Mata Pelajaran', 'icon' => 'bi-lightbulb', 'value' => $totalMataPelajaran],
            ['title' => 'Guru', 'icon' => 'bi-person-check', 'value' => $totalGuru],
            ['title' => 'Absensi', 'icon' => 'bi-calendar-check', 'value' => $totalAbsenTercatat],
          ];
        @endphp

        @foreach($cards as $card)
        <div class="col-xxl-3 col-md-6 mb-4">
          <div class="card info-card shadow-lg border-0 rounded-4">
            <div class="card-body">
              <h5 class="card-title fw-semibold text-primary">{{ $card['title'] }}</h5>
              <div class="d-flex align-items-center">
                <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-primary text-white">
                  <i class="{{ $card['icon'] }}"></i>
                </div>
                <div class="ps-3">
                  <h6 class="mb-0">{{ $card['value'] }}</h6>
                </div>
              </div>
            </div>
          </div>
        </div>
        @endforeach
        @endif

        <!-- Top 5 Kehadiran Staf -->
        <div class="col-12">
          <div class="card shadow-lg border-0 rounded-4 overflow-auto">
            <div class="card-body pb-0">
              <h5 class="card-title fw-bold text-primary">
                <i class="ri-award-line me-2"></i>Top 5 Kehadiran Staf
              </h5>
              <table class="table table-borderless align-middle">
                <thead class="table-light">
                  <tr>
                    <th>#</th>
                    <th>Nama Staf</th>
                    <th>Total Hadir</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($topStafHadir as $index => $staf)
                  <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $staf->nama }}</td>
                    <td class="fw-bold text-success">{{ $staf->total_hadir }}x</td>
                  </tr>
                  @empty
                  <tr>
                    <td colspan="3" class="text-center text-muted">Belum ada data kehadiran bulan ini.</td>
                  </tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div><!-- End Top 5 Kehadiran Staf -->

      </div>
    </div>
  </div>
</section>
@endif
@endsection
