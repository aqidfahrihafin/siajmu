@extends('master')

@section('navigation')
@endsection

@section('content')
<div class="row justify-content-center">
  <div class="col-lg-6">
    <div class="card shadow-lg border-0 rounded-4">
      <div class="card-body p-4">
        <h5 class="card-title fw-bold text-primary mb-4">
          <i class="ri-book-2-line me-2"></i>Form Tambah Data Mata Pelajaran
        </h5>

        <!-- Form Tambah Data Mata Pelajaran -->
        <form method="POST" action="{{ route('matapelajaran-simpan') }}">
          @csrf

          <div class="mb-3">
            <label class="form-label fw-semibold">Nama</label>
            <input type="text" class="form-control shadow-sm" name="nama" required>
          </div>

          <div class="mb-4">
            <label class="form-label fw-semibold">Kode</label>
            <input type="text" class="form-control shadow-sm" name="kode" required>
          </div>

          <div class="d-flex justify-content-end">
            <button type="submit" class="btn btn-success px-4 rounded-pill shadow-sm">
              <i class="ri-save-3-line me-1"></i> Simpan
            </button>
          </div>
        </form>
        <!-- End Form -->

      </div>
    </div>
  </div>
</div>
@endsection
