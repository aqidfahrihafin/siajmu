@extends('master')

@section('navigation')
@endsection

@section('content')
<div class="row justify-content-center">
  <div class="col-lg-6">
    <div class="card shadow-lg border-0 rounded-4">
      <div class="card-body p-4">
        <h5 class="card-title fw-bold text-primary mb-4">
          <i class="ri-user-add-line me-2"></i>Form Tambah Data Siswa
        </h5>

        <!-- Form Tambah Data Siswa -->
        <form method="POST" action="{{ route('siswa-simpan') }}">
          @csrf

          <div class="mb-3">
            <label class="form-label fw-semibold">Nama</label>
            <input type="text" class="form-control shadow-sm" name="nama" required>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Kode</label>
            <input type="text" class="form-control shadow-sm" name="kode">
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Jenis Kelamin</label>
            <div class="d-flex gap-4">
              <div class="form-check">
                <input class="form-check-input" type="radio" name="jenis_kelamin" id="laki" value="Laki-laki" required>
                <label class="form-check-label" for="laki">L</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" name="jenis_kelamin" id="perempuan" value="Perempuan">
                <label class="form-check-label" for="perempuan">P</label>
              </div>
            </div>
          </div>

          <div class="mb-4">
            <label class="form-label fw-semibold">Kelas</label>
            <select class="js-example-basic-single js-states form-control shadow-sm" name="id_kelas" required>
              <option value="">Pilih Kelas</option>
              @foreach($dataKelas as $value)
                <option value="{{ $value->id }}">{{ $value->nama }}</option>
              @endforeach
            </select>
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
