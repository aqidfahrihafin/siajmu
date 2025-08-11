@extends('master')

@section('navigation')
@endsection

@section('content')
<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="card shadow-lg border-0 rounded-4">
      <div class="card-body p-4">
        <h5 class="card-title fw-bold text-primary mb-4">
          <i class="ri-calendar-2-line me-2"></i>Form Tambah Data Jadwal
        </h5>

        <!-- Form Tambah Data Jadwal -->
        <form method="POST" action="{{ route('jadwal-simpan') }}">
          @csrf

          <div class="mb-3">
            <label class="form-label fw-semibold">Mata Pelajaran</label>
            <select class="js-example-basic-single js-states form-control shadow-sm" name="id_mata_pelajaran" required>
              <option value="">Pilih Mata Pelajaran</option>
              @foreach($dataMataPelajaran as $value)
                <option value="{{ $value->id }}">{{ $value->nama }}</option>
              @endforeach
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Kelas</label>
            <select class="js-example-basic-single js-states form-control shadow-sm" name="id_kelas" required>
              <option value="">Pilih Kelas</option>
              @foreach($dataKelas as $value)
                <option value="{{ $value->id }}">{{ $value->nama }}</option>
              @endforeach
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Pengajar</label>
            <select class="js-example-basic-single js-states form-control shadow-sm" name="id_guru" required>
              <option value="">Pilih Guru</option>
              @foreach($dataGuru as $value)
                <option value="{{ $value->id }}">{{ $value->nama }}</option>
              @endforeach
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Hari</label>
            <select class="js-example-basic-single js-states form-control shadow-sm" name="hari" required>
              <option value="">Pilih Hari</option>
              @foreach($dataHari as $value)
                <option value="{{ $value->nama }}">{{ $value->nama }}</option>
              @endforeach
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Jam Mulai</label>
            <input type="time" class="form-control shadow-sm" name="jam_mulai">
          </div>

          <div class="mb-4">
            <label class="form-label fw-semibold">Jam Selesai</label>
            <input type="time" class="form-control shadow-sm" name="jam_selesai">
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
