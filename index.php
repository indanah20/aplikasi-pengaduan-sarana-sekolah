<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login PPS</title>
  <link rel="icon" href="img/logo.png" type="image/x-icon" />
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
    rel="stylesheet" />

  <style>
    body {
      background-color: #2d6647;
      min-height: 100vh;
    }

    .glass-card {
      background-color: rgba(114, 139, 113, 0.9);
      backdrop-filter: blur(5px);
      border: none;
    }

    .btn-dark-green {
      background-color: #2f422f;
      color: white;
    }

    .btn-dark-green:hover {
      background-color: #1e2e1e;
      color: white;
    }
  </style>
</head>

<body class="d-flex align-items-center">
  <div class="container">
    <div class="row justify-content-center align-items-center g-8">
      <div class="col-10 col-md-5 text-center">
        <img
          src="img/sekolah1.png"
          alt="Sekolah"
          class="img-fluid"
          style="max-height: 400px" />
      </div>

      <div class="col-12 col-md-8 col-lg-6">
        <div
          class="card glass-card shadow-lg p-4 rounded-4 text-white text-center">
          <div class="card-body">
            <h2 class="fw-bold mb-4">Pengaduan Prasarana Sekolah</h2>

            <form action="proses_login.php" method="post" id="loginForm">
              <div class="mb-3">
                <input
                  type="text"
                  class="form-control form-control-lg"
                  name="username"
                  placeholder="Masukan Username atau NIS"
                  required />
              </div>
              <div class="mb-3">
                <input
                  type="password"
                  class="form-control form-control-lg"
                  id="password"
                  name="password"
                  placeholder="Masukan Password"
                  required />
              </div>
              <div class="mb-4 text-start">
                <label for="level" class="form-label fw-bold ms-1">Login Sebagai :</label>
                <select
                  class="form-select form-select-lg"
                  name="level"
                  id="level"
                  required>
                  <option value="admin">Admin</option>
                  <option value="siswa">Siswa</option>
                </select>
              </div>
              <button
                type="submit"
                name="login"
                class="btn btn-dark-green w-100 py-2 fs-5 fw-bold rounded-3 shadow-sm">
                Login
              </button>
            </form>

            <p class="mt-3 mb-0 text-dark">
              <small>Layanan Pengaduan Sarana Prasarana Sekolah</small>
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <footer
    class="fixed-bottom text-center py-2 bg-dark text-white bg-opacity-75">
    <small>@Copyright; UKK 2026: Pengaduan Prasarana Sekolah</small>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="script.js" defer></script>
</body>

</html>