@if(isset($data) && $data->count() > 0)
  @php $no = 1; @endphp
  @foreach($data as $value)
    <tr>
      <th scope="row">{{ $no++ }}</th>
      <td>{{ $value->siswa ? $value->siswa->nama : '-' }}</td>
      <td>{{ $value->siswa && $value->siswa->kelas ? $value->siswa->kelas->nama : '-' }}</td>
      <td>{{ \Carbon\Carbon::parse($value->tanggal)->format('d M Y') }}</td>
      <td>{{ $value->status_kehadiran_siswa }}</td>
    </tr>
  @endforeach
@else
  <tr>
    <td colspan="5" class="text-center">Tidak ada data untuk periode yang dipilih.</td>
  </tr>
@endif
