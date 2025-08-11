@extends ('master')
@section('navigation')
@endsection
@section('content')
<section class="section">
    @if(Auth::user()->role != 'Kepala Sekolah')
    <a type="button" class="btn btn-primary" style="margin-bottom:10px;" href="{{ route('jadwal-tambah') }}">
        <i class="ri-add-circle-fill"></i> Tambah Data
    </a>
    @endif
    
    <div class="row align-items-top">
        @foreach($data as $value)
        <div class="col-lg-3" id="item-{{$value->id}}">
          <div class="card">
            <div class="card-header">
                {{$value->hari}}, {{ date('H:i', strtotime($value->jam_mulai)) }} - {{ date('H:i', strtotime($value->jam_selesai)) }}
            </div>
            <div class="card-body">
              <h5 class="card-title">{{ $value->matapelajaran->nama }}</h5>
              <h6 class="text-muted">Kelas: {{$value->kelas->nama}}</h6>
              <h6 class="text-muted">Pengajar: {{$value->staf->nama}}</h6>
              
              @php
                  $hariIni = \Carbon\Carbon::now()->toDateString();
              @endphp

              {{-- Badge status hanya untuk selain kepala sekolah --}}
              @if(Auth::user()->role != 'Kepala Sekolah')
                  @if($value->wa_terkirim_date === $hariIni)
                      <span class="badge bg-success mt-2">📤 Terkirim Hari Ini</span>
                  @else
                      <span class="badge bg-secondary mt-2">⏳ Belum Terkirim Hari Ini</span>
                  @endif
              @endif

              {{-- Tombol khusus Kepala Sekolah untuk melihat laporan --}}
              @if(Auth::user()->role == 'Kepala Sekolah')
                  <div class="mt-3">
                      <a href="{{ route('info-absensi-perjadwal', $value->id) }}" class="btn btn-success btn-sm w-100 mb-2">
                          <i class="ri-book-read-line"></i> Lihat Absensi Guru
                      </a>
                      <a href="{{ route('info-absensi-siswa-perjadwal', $value->id) }}" class="btn btn-info btn-sm w-100 text-white">
                          <i class="ri-user-follow-line"></i> Lihat Absensi Siswa
                      </a>
                  </div>
              @endif

            </div>
            @if(Auth::user()->role != 'Kepala Sekolah')
            <div class="card-footer">
              <a type="button" class="btn btn-warning" href="{{ route('jadwal-edit', $value->id) }}">
                  <i class="ri-pencil-ruler-2-line"></i>
              </a>
              <a type="button" class="btn btn-danger" href="#" onclick="deleteData('{{csrf_token()}}', '{{ $value->id }}', 'jadwal-delete')">
                  <i class="ri-delete-bin-2-line"></i>
              </a>
            </div>
            @endif
          </div>
        </div>
        @endforeach
    </div>

    {{-- Modal Form Absensi Guru --}}
    <div class="modal fade" id="verticalycentered" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Form Rekam Absensi</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modal-absensi-content">
              
            </div>
          </div>
        </div>
    </div>
        
    {{-- Modal Form Absensi Siswa --}}
    <div class="modal fade" id="modal-siswa" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Form Rekam Absensi Siswa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="modal-siswa-content2">
                </div>
            </div>
        </div>
    </div>

<script>
function bukaFormAbsensiSiswa(jadwalId) {
  $.get('/akademik/jadwal/AbsensiSiswa', { id: jadwalId }, function(data) {
    $('#modal-siswa-content2').html(data);
    $('#modal-siswa').modal('show');
  }).fail(function(xhr) {
    console.error('Gagal load form:', xhr.responseText);
  });
}
</script>

</section>
@endsection
