@extends ('master')

@section('navigation')
@endsection

@section('content')

<form id="hapus" method="GET" action="" style="display:none;">
  @csrf 
</form>

<div class="row justify-content-center">
  <div class="col-lg-12">
    <div class="card shadow-lg border-0 rounded-4">
      <div class="card-body p-4">
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h4 class="card-title fw-bold text-primary m-0">
            <i class="ri-book-open-line me-2"></i> Mata Pelajaran
          </h4>
          @if(Auth::user()->role != 'Kepala Sekolah')
          <a class="btn btn-success rounded-pill px-4 shadow-sm" href="{{ route('matapelajaran-tambah') }}">
            <i class="ri-add-circle-fill me-1"></i> Tambah Mata Pelajaran
          </a>
          @endif
        </div>

        <!-- Tabel Data -->
        <div class="table-responsive">
          <table id="myTable" class="table table-bordered table-hover align-middle shadow-sm">
            <thead class="table-light text-center">
              <tr>
                <th>Nama Mata Pelajaran</th>
                <th>Kode</th>
                @if(Auth::user()->role != 'Kepala Sekolah')
                <th class="text-center">Opsi</th>
                @endif
              </tr>
            </thead>
            <tbody>
              @foreach($data as $value)
              <tr id="item-{{$value->id}}">
                <td>{{ $value->nama }}</td>
                <td>{{ $value->kode }}</td>
                @if(Auth::user()->role != 'Kepala Sekolah')
                <td class="text-center">
                  <a class="btn btn-outline-warning btn-sm rounded-circle me-1" href="{{ route('matapelajaran-edit', $value->id) }}" title="Edit">
                    <i class="ri-pencil-ruler-2-line"></i>
                  </a>
                  <a class="btn btn-outline-danger btn-sm rounded-circle" href="#" title="Hapus"
                    onclick="deleteData('{{csrf_token()}}', '{{ $value->id }}', 'matapelajaran-delete')">
                    <i class="ri-delete-bin-2-line"></i>
                  </a>
                </td>
                @endif
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
        <!-- End Tabel -->

      </div>
    </div>
  </div>
</div>
@endsection
