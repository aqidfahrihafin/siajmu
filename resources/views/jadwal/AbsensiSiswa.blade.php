<form method="POST">
  @csrf
  <input type="hidden" name="status-kehadiran-siswa" id="kehadiran-siswa" value="{{ $jadwal->id }}">

  <table class="table table-bordered table-hover align-middle">
    <thead class="table-light">
      <tr class="text-center">
        <th>Nama Siswa</th>
        <th>Status Kehadiran</th>
      </tr>
    </thead>
    <tbody>
      @foreach($siswa as $s)
      <tr>
        <td>{{ $s->nama }}</td>
        <td class="text-center">
          <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="id_siswa[{{ $s->id }}]" value="Hadir" id="h_{{ $s->id }}">
            <label class="form-check-label" for="h_{{ $s->id }}">H</label>
          </div>
          <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="id_siswa[{{ $s->id }}]" value="Izin" id="i_{{ $s->id }}">
            <label class="form-check-label" for="i_{{ $s->id }}">I</label>
          </div>
          <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="id_siswa[{{ $s->id }}]" value="Sakit" id="s_{{ $s->id }}">
            <label class="form-check-label" for="s_{{ $s->id }}">S</label>
          </div>
          <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="id_siswa[{{ $s->id }}]" value="Alpha" id="a_{{ $s->id }}">
            <label class="form-check-label" for="a_{{ $s->id }}">A</label>
          </div>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>

  <div class="modal-footer">
    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Batal</button>
    <button type="button" class="btn btn-primary rounded-pill" onclick="simpanAbsensiSiswa('{{ csrf_token() }}')">Submit</button>
  </div>
</form>
@if(request()->get('from') === 'autologin')
<script>
document.addEventListener('DOMContentLoaded', function () {
  var modal = new bootstrap.Modal(document.getElementById('verticalycentered'));
  modal.show();
});
</script>
@endif
