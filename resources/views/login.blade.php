<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Login | SiAjMu</title>
  <link href="assets/img/favicon.png" rel="icon">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700|Nunito:300,400,600,700|Poppins:300,400,500,600,700" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
  <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>

<body>
  <main>
    <div class="container">
      <section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">

              <a href="/" class="logo d-flex align-items-center w-auto mb-3">
                <img src="assets/img/logo.png" alt="">
                <span class="d-none d-lg-block ms-2">SiAjMu</span>
              </a>

              <div class="card shadow-lg border-0 rounded-4 w-100">
                <div class="card-body">
                  <div class="pt-3 pb-2 text-center">
                    <h5 class="card-title text-primary fw-bold">Login ke Akun Anda</h5>
                    <p class="text-muted small">Masukkan Nama Pengguna dan Kata Sandi Anda</p>
                  </div>
                  @if (session('error'))
                      <div class="alert alert-danger alert-dismissible fade show" role="alert">
                          {{ session('error') }}
                          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                      </div>
                  @endif


                  <form method="POST" action="{{ route('login-submit') }}" class="row g-3 needs-validation" novalidate>
                    @csrf

                    <div class="col-12">
                      <label for="yourUsername" class="form-label fw-semibold">Nama Pengguna</label>
                      <div class="input-group has-validation">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" name="username" class="form-control shadow-sm" id="yourUsername" required>
                        <div class="invalid-feedback">Harap masukkan Nama Pengguna Anda.</div>
                      </div>
                    </div>

                    <div class="col-12">
                      <label for="yourPassword" class="form-label fw-semibold">Kata Sandi</label>
                      <input type="password" name="password" class="form-control shadow-sm" id="yourPassword" required>
                      <div class="invalid-feedback">Harap masukkan Kata Sandi Anda.</div>
                    </div>

                    <div class="col-12">
                      <button class="btn btn-primary w-100 shadow-sm rounded-pill" type="submit">Masuk</button>
                    </div>
                  </form>

                </div>
              </div>

            </div>
          </div>
        </div>
      </section>
    </div>
  </main>

  <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/main.js"></script>
</body>

</html>
