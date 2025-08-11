@extends('master')

@section('navigation')
@endsection

@section('content')
<div class="row justify-content-center">
  <div class="col-lg-6">
    <div class="card shadow-lg border-0 rounded-4">
      <div class="card-body p-4">
        <h5 class="card-title fw-bold text-primary mb-4">
          <i class="ri-user-settings-line me-2"></i>Form Edit Data Guru
        </h5>

        <form method="POST" action="{{ route('guru-update', $data->id) }}">
          @csrf

          <div class="mb-4">
            <label class="form-label fw-semibold">Nama Guru</label>
            <input type="text" class="form-control shadow-sm" name="nama" value="{{ $data->nama }}">
          </div>

          <div class="mb-4">
            <label class="form-label fw-semibold">Nomor WhatsApp</label>
            <input type="text" class="form-control shadow-sm" name="no_wa" value="{{ $data->no_wa }}">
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
