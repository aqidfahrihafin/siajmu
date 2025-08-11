@extends ('master')
@section('navigation')
@endsection
@section('content')

<div class="row justify-content-center">
  <div class="col-lg-6">
    <div class="card shadow-lg border-0 rounded-4">
      <div class="card-body p-4">
        <h5 class="card-title fw-bold text-primary mb-4">
          <i class="ri-edit-box-line me-2"></i>Form Edit Data Staf
        </h5>

        <form method="POST" action="{{ route('staf-update', $data->id) }}">
          @csrf

          <div class="mb-3">
            <label class="form-label fw-semibold">Nama</label>
            <input type="text" class="form-control shadow-sm" name="nama" value="{{ $data->nama }}">
          </div>

          <div class="mb-4">
            <label class="form-label fw-semibold">Jabatan</label>
            <select class="form-select shadow-sm" name="id_jabatan" required>
              @foreach($dataJabatan as $value)
              <option value="{{$value->id}}" {{ $data->id_jabatan == $value->id ? 'selected' : '' }}>
                {{ $value->nama }}
              </option>
              @endforeach
            </select>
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
