@extends('master')

@section('navigation')
@endsection

@section('content')
<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="card shadow-lg border-0 rounded-4">
      <div class="card-body p-4">
        <h5 class="card-title fw-bold text-primary mb-4">
          <i class="ri-calendar-event-line me-2"></i>Form Edit Data Jadwal
        </h5>

        <form method="POST" action="{{ route('jadwal-update', $data->id) }}">
          @csrf

          <div class="mb-3">
            <label class="form-label fw-semibold">Mata Pelajaran</label>
            <select class="form-select shadow-sm js-example-basic-single" name="id_mata_pelajaran" required>
              @foreach($dataMataPelajaran as $value)
                <option value="{{ $value->id }}" {{ $data->id_mata_pelajaran == $value->id ? 'selected' : '' }}>
                  {{ $value->nama }}
                </option>
              @endforeach
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Kelas</label>
            <select class="form-select shadow-sm js-example-basic-single" name="id_kelas" required>
              <option value="">Pilih Kelas</option>
              @foreach($dataKelas as $value)
                <option value="{{ $value->id }}" {{ $data->id_kelas == $value->id ? 'selected' : '' }}>
                  {{ $value->nama }}
                </option>
              @endforeach
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Pengajar</label>
            <select class="form-select shadow-sm js-example-basic-single" name="id_guru" required>
              <option value="">Pilih Guru</option>
              @foreach($dataGuru as $value)
                <option value="{{ $value->id }}" {{ $data->id_guru == $value->id ? 'selected' : '' }}>
                  {{ $value->nama }}
                </option>
              @endforeach
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold">Hari</label>
            <select class="form-select shadow-sm js-example-basic-single" name="hari" required>
              <option value="">Pilih Hari</option>
              @foreach($dataHari as $value)
                <option value="{{ $value->nama }}" {{ $data->hari == $value->nama ? 'selected' : '' }}>
                  {{ $value->nama }}
                </option>
              @endforeach
            </select>
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label fw-semibold">Jam Mulai</label>
              <input type="time" class="form-control shadow-sm" name="jam_mulai" value="{{ $data->jam_mulai }}">
            </div>
            <div class="col-md-6 mb-4">
              <label class="form-label fw-semibold">Jam Selesai</label>
              <input type="time" class="form-control shadow-sm" name="jam_selesai" value="{{ $data->jam_selesai }}">
            </div>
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
