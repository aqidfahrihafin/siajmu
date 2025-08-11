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
            <i class="ri-user-3-line me-2"></i> Data Siswa
          </h4>
          @if(Auth::user()->role != 'Kepala Sekolah')
          <a class="btn btn-success rounded-pill shadow-sm px-4" href="{{ route('siswa-tambah') }}">
            <i class="ri-add-circle-fill me-1"></i> Tambah Siswa
          </a>
          @endif
        </div>

        <!-- Tabel Data -->
        <div class="table-responsive">
          <table id="myTable" class="table table-bordered table-hover align-middle shadow-sm">
            <thead class="table-light text-center">
              <tr>
                <th>Nama</th>
                <th>Kode</th>
                <th>Jenis Kelamin</th>
                <th>Kelas</th>
                @if(Auth::user()->role != 'Kepala Sekolah')
                <th class="text-center">Opsi</th>
                @endif
              </tr>
            </thead>
            <tbody>
              @foreach($data as $value)
              <tr id="item-{{ $value->id }}">
                <td>{{ $value->nama }}</td>
                <td>{{ $value->kode }}</td>
                <td>{{ $value->jenis_kelamin }}</td>
                <td>{{ $value->kelas->nama }}</td>
                @if(Auth::user()->role != 'Kepala Sekolah')
                <td class="text-center">
                  <a class="btn btn-outline-warning btn-sm rounded-circle me-1" href="{{ route('siswa-edit', $value->id) }}" title="Edit">
                    <i class="ri-pencil-ruler-2-line"></i>
                  </a>
                  <a class="btn btn-outline-danger btn-sm rounded-circle" href="#" title="Hapus"
                    onclick="deleteData('{{ csrf_token() }}', '{{ $value->id }}', 'siswa-delete')">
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
