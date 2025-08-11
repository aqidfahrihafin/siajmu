@extends('master')

@section('navigation')
@endsection

@section('content')
@if (session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if (session('error'))
  <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="row justify-content-center">
  <div class="col-lg-6">
    <div class="card shadow-lg border-0 rounded-4">
      <div class="card-body p-4">
        <h5 class="card-title fw-bold text-primary mb-4">
          <i class="ri-lock-password-line me-2"></i>Ubah Password
        </h5>

        <form method="POST" action="{{ route('setting-password-update') }}">
          @csrf

          <div class="mb-3">
            <label class="form-label fw-semibold">Password Lama</label>
            <input type="password" name="current_pass" class="form-control shadow-sm" required>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Password Baru</label>
            <input type="password" name="new_pass" class="form-control shadow-sm" required>
          </div>

          <div class="mb-4">
            <label class="form-label fw-semibold">Konfirmasi Password Baru</label>
            <input type="password" name="confirm_pass" class="form-control shadow-sm" required>
          </div>

          <div class="d-flex justify-content-end">
            <button type="submit" class="btn btn-success px-4 rounded-pill shadow-sm">
              <i class="ri-save-3-line me-1"></i> Simpan
            </button>
          </div>
        </form>

      </div>
    </div>
  </div>
</div>
@endsection
