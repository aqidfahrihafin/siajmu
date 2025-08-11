@extends('master')

@section('navigation')
@endsection

@section('content')

<form id="hapus" method="POST" action="" style="display:none;">
  @csrf 
</form>

<div class="row justify-content-center">
  <div class="col-lg-12">
    <div class="card shadow-lg border-0 rounded-4">
      <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h4 class="card-title fw-bold text-primary m-0">
            <i class="ri-user-3-line me-2"></i> Daftar Guru
          </h4>
          @if(Auth::user()->role != 'Kepala Sekolah')
          <a class="btn btn-success rounded-pill shadow-sm px-4" href="{{ route('guru-tambah') }}">
            <i class="ri-add-circle-fill me-1"></i> Tambah Guru
          </a>
          @endif
        </div>

        <div class="table-responsive">
          <table id="myTable" class="table table-bordered table-hover align-middle shadow-sm">
            <thead class="table-light">
              <tr>
                <th>Nama</th>
                <th>No. WhatsApp</th> <!-- Kolom baru -->
                @if(Auth::user()->role != 'Kepala Sekolah')
                <th class="text-center">Opsi</th>
                @endif
              </tr>
            </thead>
            <tbody>
              @foreach($data as $value)
              <tr id="item-{{$value->id}}">
                <td>{{ $value->nama }}</td>
                <td>{{ $value->no_wa ?? '-' }}</td> <!-- Menampilkan nomor WA -->
                @if(Auth::user()->role != 'Kepala Sekolah')
                <td class="text-center">
                  <a class="btn btn-outline-secondary btn-sm rounded-circle me-1" href="#" title="Reset Password"
                    onclick="event.preventDefault();if(confirm('Apakah Anda Yakin?')) { $('form#hapus').attr('action', '{{ route('guru-reset', $value->id) }}').submit(); }">
                    <i class="ri-lock-password-line"></i>
                  </a>
                  <a class="btn btn-outline-warning btn-sm rounded-circle me-1" href="{{ route('guru-edit', $value->id) }}" title="Edit">
                    <i class="ri-pencil-ruler-2-line"></i>
                  </a>
                  <a class="btn btn-outline-danger btn-sm rounded-circle" href="#" title="Hapus"
                    onclick="deleteData('{{csrf_token()}}', '{{ $value->id }}', 'guru-delete')">
                    <i class="ri-delete-bin-2-line"></i>
                  </a>
                </td>
                @endif
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>

      </div>
    </div>
  </div>
</div>
@endsection
