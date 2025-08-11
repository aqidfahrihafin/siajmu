<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>SiAjMu</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="{{ asset('assets/img/favicon.png') }}" rel="icon">
  <link href="{{ asset('assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css" rel="stylesheet" />
  <link href="https://cdn.datatables.net/2.1.3/css/dataTables.bootstrap4.css" rel="stylesheet" />

  <!-- Vendor CSS Files -->
  <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/quill/quill.snow.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/quill/quill.bubble.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/remixicon/remixicon.css') }}" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0/select2.min.css" rel="stylesheet" />

  <!-- Template Main CSS File -->
  <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>

  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
   integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
   crossorigin=""/>

  <style>
        #map {
            height: 80vh;
            width: 100%;
        }
  </style>

  <!-- =======================================================
  * Template Name: NiceAdmin
  * Template URL: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/
  * Updated: Apr 20 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body>

  <!-- ======= Header ======= -->
  <header id="header" class="header fixed-top d-flex align-items-center">

    <div class="d-flex align-items-center justify-content-between">
      <a href="index.html" class="logo d-flex align-items-center">
        <img src="{{ asset('assets/img/logo.png') }}" alt="">
        <span class="d-none d-lg-block">SiAjMu</span>
      </a>
      <i class="bi bi-list toggle-sidebar-btn"></i>
    </div><!-- End Logo -->

    <nav class="header-nav ms-auto">
      <ul class="d-flex align-items-center">

        <li class="nav-item d-block d-lg-none">
          <a class="nav-link nav-icon search-bar-toggle " href="#">
            <i class="bi bi-search"></i>
          </a>
        </li><!-- End Search Icon-->

        <li class="nav-item dropdown pe-3">

          <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
            <img src="{{ Auth::user()->user_img ? asset('images/' . Auth::user()->user_img) : asset('assets/img/profile-img.jpg') }}" alt="Profile" class="rounded-circle">
            <span class="d-none d-md-block dropdown-toggle ps-2">@if(Auth::user() != null){{ Auth::user()->nama }} @endif</span>
          </a><!-- End Profile Iamge Icon -->

          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
            <li class="dropdown-header">
              @if(Auth::user() != null)
              <h6>{{ Auth::user()->nama }}</h6>
              <span>{{ Auth::user()->role }}</span>
              @endif
              @if(Auth::user() == null)
              <a class="dropdown-item d-flex align-items-center" href="{{ route('login') }}">
                <i class="bi bi-box-arrow-right"></i>
                <span>Masuk</span>
              @endif
              </a>
            </li>
            <li>
              <hr class="dropdown-divider">
            </li>
        @if(Auth::user() != null)
          <li>
            <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('setting-profile') }}">
              <i class="bi bi-person fs-5 text-primary"></i>
              <span>Profil Saya</span>
            </a>
          </li>
          <li><hr class="dropdown-divider my-1"></li>

          <li>
            <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('setting-password') }}">
              <i class="bi bi-gear fs-5 text-secondary"></i>
              <span>Ubah Kata Sandi</span>
            </a>
          </li>
          <li><hr class="dropdown-divider my-1"></li>

          <li>
            <a class="dropdown-item d-flex align-items-center gap-2 text-danger" href="{{ route('logout') }}">
              <i class="bi bi-box-arrow-right fs-5"></i>
              <span>Keluar</span>
            </a>
          </li>
        @endif


          </ul><!-- End Profile Dropdown Items -->
        </li><!-- End Profile Nav -->

      </ul>
    </nav><!-- End Icons Navigation -->

  </header><!-- End Header -->
<!-- ======= Sidebar ======= -->
  <aside id="sidebar" class="sidebar">

    <ul class="sidebar-nav" id="sidebar-nav">
      <li class="nav-item">
        <a class="nav-link {{ request()->is('dashboard') ? '' : 'collapsed' }}" href="{{ route('dashboard') }}">
          <i class="bi bi-grid"></i>
          <span>Beranda</span>
        </a>
      </li><!-- End Dashboard Nav -->
      
      {{--@if(Auth::user() != null && Auth::user()->role == 'Guru')
      <li class="nav-item">
        <a class="nav-link {{ request()->is('akademik/jadwal') ? '' : 'collapsed' }}" href="{{ route('jadwal') }}">
          <i class="bi bi-person"></i>
          <span>Jadwal</span>
        </a>
      </li>
      @endif--}}

      @if(Auth::user() != null && (Auth::user()->role == 'Kepala Sekolah' || Auth::user()->role == 'Admin'))
      <li class="nav-heading">Master</li>
      <li class="nav-item">
        <a class="nav-link {{ request()->is('akademik/kelas*') ? '' : 'collapsed' }}" href="{{ route('kelas') }}">
          <i class="bi-mortarboard"></i>
          <span>Kelas</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link {{ request()->is('akademik/siswa*') ? '' : 'collapsed' }}" href="{{ route('siswa') }}">
          <i class="bi bi-people"></i>
          <span>Siswa</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link {{ request()->is('akademik/matapelajaran*') ? '' : 'collapsed' }}" href="{{ route('matapelajaran') }}">
          <i class="bi-lightbulb"></i>
          <span>Mata Pelajaran</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link {{ request()->is('akademik/guru*') ? '' : 'collapsed' }}" href="{{ route('guru') }}">
          <i class="bi-person-check"></i>
          <span>Guru</span>
        </a>
      </li>

      <li class="nav-item">
        <a class="nav-link {{ request()->is('akademik/jadwal*') ? '' : 'collapsed' }}" href="{{ route('jadwal') }}">
          <i class="bi-journal-text"></i>
          <span>Jadwal</span>
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link {{ request()->is('staf') ? '' : 'collapsed' }}" href="{{ route('staf') }}">
          <i class="bi bi-person"></i>
          <span>Staf</span>
        </a>
      </li><!-- End Dashboard Nav -->
      @endif
     
      
      
      <li class="nav-heading">Informasi</li>
      @if(Auth::user() != null && Auth::user()->role != 'Guru')
      <li class="nav-item">
        <a class="nav-link {{ request()->is('informasi/buku*') ? '' : 'collapsed' }}" href="{{ route('info-honor') }}">
          <i class="bi-cash-stack"></i>
          <span>Informasi Honor</span>
        </a>
      @endif
      </li><!-- End Register Page Nav -->
      @if(Auth::user() != null && !in_array(Auth::user()->role, ['Guru', 'Kepala Sekolah']))
      <li class="nav-item">
        <a class="nav-link {{ request()->is('informasi/pengunjung*') ? '' : 'collapsed' }}" href="{{ route('info-absensi') }}">
          <i class="bi-calendar-check"></i>
          <span>Informasi Jurnal Guru</span>
        </a>
       @endif
      </li><!-- End Register Page Nav -->
      @if(Auth::check() && Auth::user()->role != 'Bendahara' && Auth::user()->role != 'Kepala Sekolah')
      <li class="nav-item">
        <a class="nav-link {{ request()->is('informasi/pengunjung*') ? '' : 'collapsed' }}" href="{{ route('info-absensi-siswa') }}">
          <i class="bi-list-check"></i>
          <span>Informasi Absensi Siswa</span>
        </a>
       @endif
      </li><!-- End Register Page Nav -->

      @if(Auth::user() != null && !in_array(Auth::user()->role, ['Guru', 'Kepala Sekolah']))
      <li class="nav-heading">Pengaturan</li>

      <li class="nav-item">
        <a class="nav-link {{ request()->is('setting/system*') ? '' : 'collapsed' }}" href="{{ route('setting-system') }}">
          <i class="bi-gear"></i>
          <span>Sistem</span>
        </a>
      </li><!-- End Register Page Nav -->
      @endif

    </ul>

  </aside><!-- End Sidebar-->


  <main id="main" class="main">

    <div class="pagetitle">
      @section('navigation')
      <!--h1>Blank Page</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="index.html">Home</a></li>
          <li class="breadcrumb-item">Pages</li>
          <li class="breadcrumb-item active">Blank</li>
        </ol>
      </nav-->
    </div><!-- End Page Title -->

    <section class="section {{ request()->is('dashboard') ? 'dashboard' : '' }}">
      @yield('content')
    </section>

  </main><!-- End #main -->

  <!-- ======= Footer ======= >
  <footer id="footer" class="footer">
    <div class="copyright">
      &copy; Copyright <strong><span>NiceAdmin</span></strong>. All Rights Reserved
    </div>
    <div class="credits">
      <!-- All the links in the footer should remain intact. -->
      <!-- You can delete the links only if you purchased the pro version. -->
      <!-- Licensing information: https://bootstrapmade.com/license/ -->
      <!-- Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/nice-admin-bootstrap-admin-html-template/>
      Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
    </div>
  </footer>< End Footer -->

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
  <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/js/bootstrap.min.js"></script>
  <script src="https://cdn.datatables.net/2.1.3/js/dataTables.js"></script>
  <script src="https://cdn.datatables.net/2.1.3/js/dataTables.bootstrap4.js"></script>

  <!-- Vendor JS Files -->
  <script src="{{ asset('assets/vendor/apexcharts/apexcharts.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/chart.js/chart.umd.js') }}"></script>
  <script src="{{ asset('assets/vendor/echarts/echarts.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/quill/quill.js') }}"></script>
  <script src="{{ asset('assets/vendor/tinymce/tinymce.min.js') }}"></script>
  <script src="{{ asset('assets/vendor/php-email-form/validate.js') }}"></script>
  <script src="{{ asset('assets/sweetalert/sweetalert2.all.min.js') }}"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-beta.1/js/select2.min.js"></script>

  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
     integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
     crossorigin=""></script>
     
  <!-- Template Main JS File -->
  <script src="{{ asset('assets/js/main.js') }}"></script>

  

  <script>
    $('#myTable').DataTable();
    // In your Javascript (external .js resource or <script> tag)
    $(document).ready(function() {
        $('.js-example-basic-single').select2();
    });
    
    function prosesFilter(token, act, form) {
        var tanggalAwal = $('#tanggalAwal').val();
        var tanggalAkhir = $('#tanggalAkhir').val();
        

        if(form == "Absensi"){
          var idguru = $('#idguru').val();
          $.post(act, {
                _token: token,
                tanggalAwal: tanggalAwal,
                tanggalAkhir: tanggalAkhir,
                idguru: idguru,
            },
            function (data) {
                $('#table-data').html(data);
            });
        }else{
          $.post(act, {
                _token: token,
                tanggalAwal: tanggalAwal,
                tanggalAkhir: tanggalAkhir,
            },
            function (data) {
                $('#table-data').html(data);
            });
        }
        
    }

 function prosesFilterSiswa(token, act, form) {
    var tanggalAwal = $('#tanggalAwal').val();
    var tanggalAkhir = $('#tanggalAkhir').val();
    var id_siswa = $('#id_siswa').val();
    var id_kelas = $('#id_kelas').val();

    // Buat objek data dinamis
    var dataFilter = {
        _token: token
    };

    // Hanya tambahkan nilai jika ada
    if (tanggalAwal) dataFilter.tanggalAwal = tanggalAwal;
    if (tanggalAkhir) dataFilter.tanggalAkhir = tanggalAkhir;
    if (id_siswa) dataFilter.id_siswa = id_siswa;
    if (id_kelas) dataFilter.id_kelas = id_kelas;

    if (form === "AbsensiSiswa") {
        $.post(act, dataFilter, function (data) {
            $('#table-data').html(data);
        }).fail(function (xhr) {
            alert("Terjadi kesalahan: " + xhr.responseText);
        });
    } else {
        console.warn("Form tidak dikenali.");
    }
}
function cetakData(act, form) {
    var tanggalAwal = $('#tanggalAwal').val();
    var tanggalAkhir = $('#tanggalAkhir').val();
    document.getElementById('tanggalAwalCetak').value = tanggalAwal;
    document.getElementById('tanggalAkhirCetak').value = tanggalAkhir;

    if (form == "AbsensiGuru") {
        var idguru = $('#idguru').val();
        document.getElementById('idguruCetak').value = idguru;
    } else if (form == "AbsensiSiswa") {
        var id_siswa = $('#id_siswa').val();
        var id_kelas = $('#id_kelas').val();

        // ✅ Gantilah ke input hidden milik form CETAK
        document.getElementById('id_siswaCetak').value = id_siswa;
        document.getElementById('id_kelasCetak').value = id_kelas;
    }

    document.getElementById('cetak-form').submit();
}
function editData(token, id, act, target, method = 'POST') {
    if (method === 'GET') {
        $.ajax({
            url: act + '/' + id,
            type: 'GET',
            dataType: 'json',  // Expect JSON from server
            success: function (data) {
                if (data.status === 'success') {
                    $(target).html(data.html);
                    $(target).closest('.modal').modal('show');
                } else if (data.status === 'error') {
                    alert(data.message);
                } else {
                    // Kalau server balikan bukan format JSON yang diharapkan, tampilkan langsung
                    $(target).html(data);
                    $(target).closest('.modal').modal('show');
                }
            },
            error: function (xhr) {
                let msg = 'Terjadi kesalahan saat memuat data.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    msg = xhr.responseJSON.message;
                }
                alert(msg);
            }
        });
    } else {
        $.ajax({
            url: act,
            type: 'POST',
            dataType: 'json',
            data: {
                _token: token,
                id: id
            },
            success: function (data) {
                if (data.status === 'success') {
                    $(target).html(data.html);
                    $(target).closest('.modal').modal('show');
                } else if (data.status === 'error') {
                    alert(data.message);
                } else {
                    $(target).html(data);
                    $(target).closest('.modal').modal('show');
                }
            },
            error: function (xhr) {
                let msg = 'Terjadi kesalahan saat memuat data.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    msg = xhr.responseJSON.message;
                }
                alert(msg);
            }
        });
    }
}

    function deleteData(token, id, act) {
          Swal.fire({
              title: 'Anda Yakin ?',
              text: "",
              icon: 'warning',
              showCancelButton: true,
              confirmButtonColor: '#4caf50',
              cancelButtonColor: '#d33',
              confirmButtonText: 'Ya, hapus!',
              cancelButtonText: 'Batal',
          }).then((result) => {
              if (result.value) {
                  $.post(act, {
                      _token: token,
                      id: id
                  },
                      function (data) {
                      });
                  Swal.fire(
                      'Sukses!',
                      'Data Berhasil dihapus!',
                      'success'
                  )
                  $("#item-" + id).hide();
              }
          });
    }

    function simpanAbsensi(token) {
        // Ambil nilai dari form
        const idJadwal = document.getElementById("id-jadwal-for-absensi").value;
        const pokokPembahasan = document.getElementById("pokok_pembahasan_absensi").value;

        // Ambil IP pengguna dari layanan eksternal
            fetch('https://api.ipify.org?format=json')
                .then(response => response.json())
                .then(data => {
                    const ipPengguna = data.ip;;

                // Kirim data ke server menggunakan AJAX
                $.ajax({
                    url: 'akademik/jadwal/simpan-absensi', // Endpoint API di Laravel
                    type: 'POST',
                    data: {
                        _token: token, // Token CSRF
                        id: idJadwal,
                        pokok_pembahasan: pokokPembahasan,
                        ip: ipPengguna 
                    },
                    success: function (response) {
                        if (response.status === 'success') {
                            Swal.fire('Sukses!', response.message, 'success');
                        } else {
                            Swal.fire('Gagal!', response.message, 'error');
                        }

                    },
                    error: function (xhr) {
                        const error = xhr.responseJSON ? xhr.responseJSON.message : 'Terjadi kesalahan pada server.';
                        Swal.fire('Gagal', error, 'error');
                    }
                });
            },
            function (error) {
                Swal.fire('Gagal', 'Tidak dapat terhubung. Pastikan Wifi Aktif.', 'error');
            }

        );
        $('#verticalycentered').modal('hide');
    }
function simpanAbsensiSiswa(token) {
    const idJadwal = document.querySelector('input[name="status-kehadiran-siswa"]').value;

    let kehadiran_siswa = {};
    // Loop semua input radio yang dipilih, berdasarkan name="id_siswa[ID]"
    document.querySelectorAll('input[name^="id_siswa"]:checked').forEach(function(input) {
        // Ambil ID siswa dari name="id_siswa[ID]"
        const name = input.getAttribute('name');
        const id_siswa = name.match(/\d+/)[0]; // Ambil angka dari id_siswa[123]
        const status = input.value;
        kehadiran_siswa[id_siswa] = status;
    });

        // Ambil IP pengguna dari layanan eksternal
            fetch('https://api.ipify.org?format=json')
                .then(response => response.json())
                .then(data => {
                    const ipPengguna = data.ip;;

            $.ajax({
                url: 'akademik/jadwal/simpan-absensi-siswa',
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': token
                },
                data: {
                    id: idJadwal,
                    status_kehadiran_siswa: kehadiran_siswa,
                    ip: ipPengguna
                },
                success: function (response) {
                    if (response.status === 'success') {
                        Swal.fire('Sukses!', response.message, 'success');
                        $('#modal-siswa').modal('hide');
                    } else {
                        Swal.fire('Gagal!', response.message, 'error');
                    }
                },
                error: function (xhr) {
                    const error = xhr.responseJSON ? xhr.responseJSON.message : 'Terjadi kesalahan pada server.';
                    Swal.fire('Gagal', error, 'error');
                }
            });
        },
            function (error) {
                Swal.fire('Gagal', 'Tidak dapat terhubung. Pastikan Wifi Aktif.', 'error');
            }

    );
}
document.addEventListener("DOMContentLoaded", function () {
    window.rekapData = function () {
        try {
            const tanggalAwal = document.getElementById('tanggalAwal').value || '';
            const tanggalAkhir = document.getElementById('tanggalAkhir').value || '';
            const idSiswa = document.getElementById('id_siswa').value || '';
            const idKelas = document.getElementById('id_kelas').value || '';

            // Ganti ke input milik form rekap
            document.getElementById('tanggalAwalRekap').value = tanggalAwal;
            document.getElementById('tanggalAkhirRekap').value = tanggalAkhir;
            document.getElementById('id_siswaRekap').value = idSiswa;
            document.getElementById('id_kelasRekap').value = idKelas;

            document.getElementById('rekap-form').submit();
        } catch (e) {
            console.error('rekapData error:', e);
        }
    }
});

  </script>

</body>

</html>
