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

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
          <h4 class="card-title fw-bold text-primary m-0">
            <i class="ri-user-3-line me-2"></i> Data Siswa
          </h4>
          @if(Auth::user()->role != 'Kepala Sekolah')
          <a class="btn btn-success rounded-pill shadow-sm px-4"
             href="{{ route('siswa-tambah') }}">
            <i class="ri-add-circle-fill me-1"></i> Tambah Siswa
          </a>
          @endif
        </div>

        {{-- Tabel --}}
        <div class="table-responsive">
          <table class="table table-bordered table-hover align-middle shadow-sm">
            <thead class="table-light text-center">
              <tr>
                <th style="width:220px">Kelas / Nama</th>
                <th>Kode</th>
                <th>Jenis Kelamin</th>
                @if(Auth::user()->role != 'Kepala Sekolah')
                <th style="width:140px">Opsi</th>
                @endif
              </tr>
            </thead>
            <tbody>

@php
    use Illuminate\Support\Str;
    $groupKelas = $data->groupBy(fn($s) => $s->kelas->nama);
@endphp

@foreach($groupKelas as $kelas => $siswas)

    {{-- HEADER KELAS --}}
    <tr class="table-success fw-bold kelas-row cursor-pointer"
        data-kelas="{{ Str::slug($kelas) }}">
      <td colspan="4">
        <i class="ri-arrow-right-s-line toggle-kelas me-1"></i>
        {{ $kelas }}
      </td>
    </tr>

    @foreach($siswas as $siswa)
    {{-- DATA SISWA --}}
    <tr class="siswa-row d-none"
        data-parent="{{ Str::slug($kelas) }}">
      <td>{{ $siswa->nama }}</td>
      <td class="text-center">{{ $siswa->kode }}</td>
      <td class="text-center">{{ $siswa->jenis_kelamin }}</td>
      @if(Auth::user()->role != 'Kepala Sekolah')
      <td class="text-center">
        <a class="btn btn-outline-warning btn-sm rounded-circle me-1"
           href="{{ route('siswa-edit', $siswa->id) }}">
          <i class="ri-pencil-ruler-2-line"></i>
        </a>
        <a class="btn btn-outline-danger btn-sm rounded-circle"
           href="#"
           onclick="deleteData('{{ csrf_token() }}','{{ $siswa->id }}','siswa-delete')">
          <i class="ri-delete-bin-2-line"></i>
        </a>
      </td>
      @endif
    </tr>
    @endforeach

@endforeach

            </tbody>
          </table>
        </div>

      </div>
    </div>
  </div>
</div>

{{-- SCRIPT TOGGLE --}}
<script>
document.querySelectorAll('.kelas-row').forEach(kelas => {
    kelas.addEventListener('click', function () {
        let key = this.dataset.kelas;
        let icon = this.querySelector('.toggle-kelas');

        document.querySelectorAll(`[data-parent="${key}"]`)
            .forEach(row => row.classList.toggle('d-none'));

        icon.classList.toggle('ri-arrow-right-s-line');
        icon.classList.toggle('ri-arrow-down-s-line');
    });
});
</script>

<style>
.cursor-pointer { cursor: pointer; }
.kelas-row:hover { background:#e9f7ef; }
</style>

@endsection
