@extends('master')

@section('navigation')
@endsection

@section('content')
<div class="row justify-content-center">

  {{-- VALIDASI IP (HANYA ADMIN) --}}
  @if(Auth::user() && Auth::user()->role == 'Admin')
  <div class="col-lg-6 mb-4">
    <div class="card shadow border-0 rounded-4">
      <div class="card-body p-4">
        @if(session('success_ip'))
  <div class="alert alert-success rounded-pill text-center">
    {{ session('success_ip') }}
  </div>
@endif
        <h4 class="card-title text-center fw-bold text-primary mb-4">
          🔒 Pengaturan Validasi IP Absensi
        </h4>

        <form method="POST" action="{{ route('setting-update-ip') }}">
          @csrf
        {{-- STATUS VALIDASI --}}
        <div class="mb-3">
          <label for="aktifkan_validasi" class="form-label fw-semibold">Status Validasi</label>
          <select class="form-select rounded-pill" id="aktifkan_validasi" name="aktifkan_validasi" required>
            <option value="1" {{ isset($validasiAktif) && $validasiAktif === 1 ? 'selected' : '' }}>Validasi IP Aktif</option>
            <option value="0" {{ isset($validasiAktif) && $validasiAktif === 0 ? 'selected' : '' }}> Validasi IP Nonaktifkan</option>
          </select>
          <div class="form-text">Jika nonaktif, guru dapat absensi dari jaringan manapun.</div>
          <input type="hidden" name="validasiAktifId" value="{{ $validasiAktifId ?? '' }}">
        </div>


          {{-- IP VALID --}}
          <div class="mb-3">
            <label for="validIP" class="form-label fw-semibold">Daftar IP Valid</label>
            <input type="text" class="form-control rounded-pill" name="validIP" id="validIP"
              value="{{ $validIP->nama ?? '' }}" placeholder="Contoh: 192.168.1.1, 10.125.223.64" required>
            <div class="form-text">Pisahkan dengan koma jika lebih dari satu.</div>
            <input type="hidden" name="validIPid" value="{{ $validIP->id ?? '' }}">
          </div>

          <input type="hidden" name="statusValidasi" value="IP">
          <input type="hidden" name="statusValidasiid" value="{{ $statusValidasi->id ?? '' }}">

          {{-- BUTTON --}}
          <div class="d-grid mt-4">
            <button type="submit" class="btn btn-success rounded-pill fw-semibold">
              💾 Simpan Pengaturan IP
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
  @endif
{{-- RATE GAJI GLOBAL (SEMUA ROLE BISA) --}}
<div class="col-lg-6 mb-4">
  <div class="card shadow border-0 rounded-4">
    <div class="card-body p-4">


@if(session('success_rate'))
  <div class="alert alert-success rounded-pill text-center">
    {{ session('success_rate') }}
  </div>
@endif


      <h4 class="card-title text-center fw-bold text-primary mb-4">
        💰 Pengaturan Rate Gaji Global
      </h4>

      <form method="POST" action="{{ route('setting-update-rate') }}">
        @csrf

        <div class="mb-3">
          <label for="rate_gaji" class="form-label fw-semibold">Rate Gaji</label>
          <input type="number"
                 class="form-control rounded-pill"
                 name="rate_gaji"
                 id="rate_gaji"
                 value="{{ old('rate_gaji', $rateGaji->nama ?? '') }}"
                 placeholder="Contoh: 5000"
                 required>
          <div class="form-text">Berlaku untuk seluruh guru.</div>
        </div>

        <div class="d-grid mt-4">
          <button type="submit" class="btn btn-primary rounded-pill fw-semibold">
            💾 Simpan Rate Gaji
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
{{-- PENGATURAN PESAN WA OTOMATIS (HANYA ADMIN) --}}
@if(Auth::user() && Auth::user()->role == 'Admin')
<div class="col-lg-6 mb-4">
  <div class="card shadow border-0 rounded-4">
    <div class="card-body p-4">

      @if(session('success_pesan_wa'))
      <div class="alert alert-success rounded-pill text-center">
        {{ session('success_pesan_wa') }}
      </div>
      @endif

      <h4 class="card-title text-center fw-bold text-primary mb-4">
        📩 Pengaturan Pesan WA Otomatis
      </h4>

      <form method="POST" action="{{ route('setting-update-pesan-wa') }}">
        @csrf

        <div class="mb-3">
          <label for="pesan_wa" class="form-label fw-semibold">Isi Pesan WA</label>
          <textarea class="form-control rounded-4" name="pesan_wa" id="pesan_wa" rows="4" required>{{ old('pesan_wa', $pesanWa->nama ?? '') }}</textarea>
          <div class="form-text">Gunakan placeholder seperti <code>{NAMA}</code> atau <code>{JAM}</code> jika perlu.</div>
          <input type="hidden" name="pesan_wa_id" value="{{ $pesanWa->id ?? '' }}">
        </div>

        <div class="d-grid mt-4">
          <button type="submit" class="btn btn-warning rounded-pill fw-semibold">
            💾 Simpan Pesan WA
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endif

@endsection
