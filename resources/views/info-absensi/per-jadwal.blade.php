@extends('master')
@section('content')
<section class="section">
    <h4>Absensi Guru - {{ $jadwal->mataPelajaran->nama }} | {{ $jadwal->kelas->nama }}</h4>
    <p>Pengajar: {{ $jadwal->staf->nama }}</p>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Pokok Pembahasan</th>
                <th>Status Kehadiran</th>
            </tr>
        </thead>
        <tbody>
            @foreach($absensi as $a)
                <tr>
                    <td>{{ $a->tanggal }}</td>
                    <td>{{ $a->pokok_pembahasan }}</td>
                    <td>{{ $a->status_kehadiran }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</section>
@endsection
