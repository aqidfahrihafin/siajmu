@extends ('master')

@section('navigation')
@endsection

@section('content')
<section class="section">

@if(Auth::user()->role != 'Kepala Sekolah')
<a class="btn btn-primary mb-3" href="{{ route('jadwal-tambah') }}">
    <i class="ri-add-circle-fill"></i> Tambah Data
</a>
@endif

<div class="table-responsive">
<table class="table table-bordered align-middle">
    <thead class="table-success text-center">
        <tr>
            <th style="width:220px">Hari / Jam</th>
            <th>Mata Pelajaran</th>
            <th>Kelas</th>
            <th>Waktu</th>
            <th>Guru</th>
            <th style="width:160px">Aksi</th>
        </tr>
    </thead>
    <tbody>

@php
    use Illuminate\Support\Str;
    $groupHari = $data->groupBy('hari');
@endphp

@foreach($groupHari as $hari => $jadwals)

    {{-- HEADER HARI --}}
    <tr class="table-light fw-bold hari-row cursor-pointer"
        data-hari="{{ Str::slug($hari) }}">
        <td colspan="6">
            <i class="ri-arrow-right-s-line toggle-hari me-1"></i>
            {{ $hari }}
        </td>
    </tr>

    @php
        // Urutkan jadwal berdasarkan jam
        $jadwalsSorted = $jadwals->sortBy('jam_mulai')->values();

        // Kelompokkan otomatis jadi Jam ke-1,2,3
        $jamGroups = $jadwalsSorted->groupBy('jam_mulai');
        $jamKe = 1;
    @endphp

    @foreach($jamGroups as $jam => $items)

        {{-- HEADER JAM --}}
        <tr class="jam-row fw-bold d-none cursor-pointer bg-success-subtle"
            data-parent="{{ Str::slug($hari) }}"
            data-jam="jam{{ $jamKe }}-{{ Str::slug($hari) }}">
            <td colspan="6">
                <i class="ri-arrow-right-s-line toggle-jam me-1"></i>
                🕒 Jam ke-{{ $jamKe }}
            </td>
        </tr>

        @foreach($items as $jadwal)
        {{-- ISI JADWAL --}}
        <tr class="jadwal-row d-none"
            data-parent="jam{{ $jamKe }}-{{ Str::slug($hari) }}">
            <td></td>
            <td>{{ $jadwal->matapelajaran->nama }}</td>
            <td>{{ $jadwal->kelas->nama }}</td>
            <td>
                {{ date('H:i', strtotime($jadwal->jam_mulai)) }} -
                {{ date('H:i', strtotime($jadwal->jam_selesai)) }}
            </td>
            <td>{{ $jadwal->staf->nama }}</td>
            <td class="text-center">
                @if(Auth::user()->role == 'Kepala Sekolah')
                    <a href="{{ route('info-absensi-perjadwal', $jadwal->id) }}"
                       class="btn btn-success btn-sm mb-1 w-100">
                        Absensi Guru
                    </a>
                    <a href="{{ route('info-absensi-siswa-perjadwal', $jadwal->id) }}"
                       class="btn btn-info btn-sm text-white w-100">
                        Absensi Siswa
                    </a>
                @else
                    <a href="{{ route('jadwal-edit', $jadwal->id) }}"
                       class="btn btn-warning btn-sm">
                        <i class="ri-pencil-line"></i>
                    </a>
                    <button class="btn btn-danger btn-sm"
                        onclick="deleteData('{{ csrf_token() }}','{{ $jadwal->id }}','jadwal-delete')">
                        <i class="ri-delete-bin-line"></i>
                    </button>
                @endif
            </td>
        </tr>
        @endforeach

        @php $jamKe++; @endphp
    @endforeach

@endforeach

    </tbody>
</table>
</div>

</section>

{{-- SCRIPT TOGGLE --}}
<script>
document.querySelectorAll('.hari-row').forEach(hari => {
    hari.addEventListener('click', function () {
        let key = this.dataset.hari;
        let icon = this.querySelector('.toggle-hari');

        document.querySelectorAll(`[data-parent="${key}"]`)
            .forEach(el => el.classList.toggle('d-none'));

        icon.classList.toggle('ri-arrow-right-s-line');
        icon.classList.toggle('ri-arrow-down-s-line');
    });
});

document.querySelectorAll('.jam-row').forEach(jam => {
    jam.addEventListener('click', function () {
        let key = this.dataset.jam;
        let icon = this.querySelector('.toggle-jam');

        document.querySelectorAll(`[data-parent="${key}"]`)
            .forEach(el => el.classList.toggle('d-none'));

        icon.classList.toggle('ri-arrow-right-s-line');
        icon.classList.toggle('ri-arrow-down-s-line');
    });
});
</script>

<style>
.cursor-pointer { cursor:pointer; }
.hari-row:hover { background:#eef6f0; }
.jam-row:hover { background:#d1e7dd; }
</style>

@endsection
