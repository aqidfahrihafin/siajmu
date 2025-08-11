@extends('master')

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
            <i class="ri-home-4-line me-2"></i> Data Kelas
          </h4>
          @if(Auth::user()->role != 'Kepala Sekolah')
          <a href="{{ route('kelas-tambah') }}" class="btn btn-success rounded-pill px-4 shadow-sm">
            <i class="ri-add-circle-fill me-1"></i> Tambah Kelas
          </a>
          @endif
        </div>

        <!-- Tabel Data -->
        <div class="table-responsive">
          <table id="myTable" class="table table-bordered table-hover align-middle shadow-sm">
            <thead class="table-light text-center">
              <tr>
                <th>Nama Kelas</th>
                <th>Kode</th>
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
                @if(Auth::user()->role != 'Kepala Sekolah')
                <td class="text-center">
                  <a class="btn btn-outline-warning btn-sm rounded-circle me-1" href="{{ route('kelas-edit', $value->id) }}" title="Edit">
                    <i class="ri-pencil-ruler-2-line"></i>
                  </a>
                  <a class="btn btn-outline-danger btn-sm rounded-circle" href="#" title="Hapus"
                    onclick="deleteData('{{ csrf_token() }}', '{{ $value->id }}', 'kelas-delete')">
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
