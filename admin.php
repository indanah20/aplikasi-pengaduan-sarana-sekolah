<?php
include 'koneksi.php';
if (!isset($_SESSION['level']) || $_SESSION['level'] != "admin") {
  header("location: index.html");
}
?>
<!doctype html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="icon" href="img/logo.png" type="image/x-icon" />
  <title>Admin</title>
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
    rel="stylesheet" />
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" />

  <style>
    /* 1. SAMAKAN BACKGROUND UTAMA */
    body {
      background-color: #cdebda;
      color: #2d6647;
      font-family:
        "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
      min-height: 100vh;
    }

    .glass-card {
      background-color: #2d6647;
      backdrop-filter: blur(5px);
      border: 1px solid rgba(255, 255, 255, 0.1);
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .wrapper {
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    .main-container {
      flex: 1;
      display: flex;
      overflow: hidden;
    }

    #content {
      width: 100%;
      padding: 30px;
      overflow-y: auto;
    }

    /* Navbar Atas */
    .navbar-glass {
      background-color: rgba(45, 102, 71, 0.8);
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    select,
    option {
      height: 40px;
      font-size: 14px;
    }

    footer {
      background-color: #2d6647;
      border-top: 1px solid rgba(255, 255, 255, 0.1);
      padding: 15px;
    }
  </style>
</head>

<body>
  <div class="wrapper">
    <header class="navbar navbar-dark navbar-glass sticky-top p-3 shadow-sm">
      <div class="container-fluid">
        <a class="navbar-brand fw-bold fs-4" href="#">
          <i class="bi bi-building-check me-2"></i>Sistem Pengaduan
        </a>
        <div class="d-flex">
          <div class="dropdown">
            <a
              href="#"
              class="d-flex align-items-center text-white text-decoration-none dropdown-toggle"
              data-bs-toggle="dropdown">
              <img
                src="img/sekolah1.png"
                alt=""
                width="32"
                height="32"
                class="rounded-circle me-2" />
              <strong>Admin</strong>
            </a>
            <ul class="dropdown-menu dropdown-menu-dark text-small shadow">
              <li><a class="dropdown-item" href="logout.php">Sign out</a></li>
            </ul>
          </div>
        </div>
      </div>
    </header>

    <div class="main-container">

      <main id="content">
        <h2 class="fw-bold mb-4">Dashboard Laporan</h2>

        <div class="card glass-card rounded-4 p-4">
          <h4 class="mb-3 text-white">Laporan Terbaru</h4>
          <div class="table-responsive">
            <table
              class="table table-dark table-hover text-white bg-transparent"
              style="--bs-table-bg: transparent">
              <thead>
                <tr>
                  <th>#</th>
                  <th>Pelapor</th>
                  <th>Masalah</th>
                  <th>lokasi</th>
                  <th>FeedBack</th>
                  <th>Status</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                <?php
                if (mysqli_num_rows($query) > 0) {
                  $no = 1;
                  foreach ($query as $data) {
                ?>
                    <tr>
                      <td><?= $no++; ?></td>
                      <td><?= $data['nama_siswa'] ?></td>
                      <td><?= $data['ket'] ?></td>
                      <td><?= $data['lokasi'] ?></td>
                      <td><?= !empty($data['feedback']) ? $data['feedback'] : 'Silakan Beri Feedback'; ?></td>
                      <td><span class="badge <?= $data['status'] == 'Selesai' ? '' : 'bg-warning'; ?>" <?= $data['status'] == 'Selesai' ? 'style="background-color: #7cb796;"' : '' ?>><?= !empty($data['status']) ? $data['status'] : 'Menunggu'; ?></span></td>
                      <td class="d-flex gap-2">
                        <button type="button" class="btn btn-sm btn-outline-light" data-bs-toggle="modal" data-bs-target="#editModal" data-id="<?= $data['id_aspirasi'] ?>" data-id-input="<?= $data['id_input'] ?>" data-status="<?= $data['status'] ?>" data-feedback="<?= $data['feedback'] ?>" data-nama="<?= $data['nama_siswa'] ?>" data-ket="<?= $data['ket'] ?>" data-lokasi="<?= $data['lokasi'] ?>">
                          Edit
                        </button>
                        <a href="hapus_aspirasi.php?id_input=<?= $data['id_input'] ?>" class="btn btn-sm btn-outline-light" onclick="return confirm('Apakah anda yakin ingin menghapus data ini?')">
                          Hapus
                        </a>
                      </td>
                    </tr>
                  <?php }
                } else { ?>
                  <tr>
                    <td colspan="7" class="text-center py-3">Belum ada laporan</td>
                  </tr>
                <?php } ?>
              </tbody>
            </table>
          </div>
        </div>
      </main>
    </div>

    <footer class="text-center text-white">
      <small>© 2026 Aplikasi Pengaduan Sekolah - SMK RPL</small>
    </footer>
  </div>

  <!-- Modal -->
  <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content glass-card">
        <div class="modal-body  rounded-4 p-4 h-10">
          <div class="modal-header">
            <h4 class="modal-title mb-6 text-white" id="editModalLabel">Edit Aspirasi</h4>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <form action="proses_edit.php" method="POST" id="editForm">
            <input type="hidden" name="id_aspirasi" id="edit_id_aspirasi">
            <input type="hidden" name="id_input" id="edit_id_input">
            <div data-mdb-input-init class="form-outline mb-3">
              <label class="form-label text-white" for="edit_nama">Pelapor</label>
              <input
                type="text"
                id="edit_nama"
                class="form-control"
                readonly />
            </div>
            <div data-mdb-input-init class="form-outline mb-3">
              <label class="form-label text-white" for="edit_ket">Masalah</label>
              <input
                type="text"
                id="edit_ket"
                class="form-control"
                readonly />
            </div>
            <div data-mdb-input-init class="form-outline mb-3">
              <label class="form-label text-white" for="edit_lokasi">Lokasi</label>
              <input
                type="text"
                id="edit_lokasi"
                class="form-control"
                readonly />
            </div>
            <div data-mdb-input-init class="form-outline mb-3">
              <label class="form-label text-white" for="edit_feedback">FeedBack</label>
              <input
                type="text"
                id="edit_feedback"
                class="form-control"
                placeholder="Silakan Berikan FeedBack"
                name="feedback" />
            </div>
            <div data-mdb-input-init class="form-outline mb-2">
              <label class="form-label text-white" for="edit_status">Status Penyelesaian</label>
              <select
                name="status"
                id="edit_status"
                class="form-select form-select">
                <option value="" hidden>Pilih Kategori</option>
                <option value="Sedang Diproses">Sedang Diproses</option>
                <option value="Selesai">Selesai</option>
              </select>
            </div>
            <div class="d-grid gap-3 mt-3">
              <button
                data-mdb
                type="submit"
                class="btn btn-success"
                name="simpan">
                Kirim Aspirasi
              </button>
            </div>
          </form>

        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    var editModal = document.getElementById('editModal');
    editModal.addEventListener('show.bs.modal', function(event) {
      // Button that triggered the modal
      var button = event.relatedTarget;
      // Extract info from data-* attributes
      var id = button.getAttribute('data-id');
      var idInput = button.getAttribute('data-id-input');
      var status = button.getAttribute('data-status');
      var feedback = button.getAttribute('data-feedback');
      var nama = button.getAttribute('data-nama');
      var ket = button.getAttribute('data-ket');
      var lokasi = button.getAttribute('data-lokasi');

      // Update the modal's content.
      var modalBodyInputId = editModal.querySelector('.modal-body #edit_id_aspirasi');
      var modalBodyInputIdInput = editModal.querySelector('.modal-body #edit_id_input');
      var modalBodyInputStatus = editModal.querySelector('.modal-body #edit_status');
      var modalBodyInputFeedback = editModal.querySelector('.modal-body #edit_feedback');
      var modalBodyInputNama = editModal.querySelector('.modal-body #edit_nama');
      var modalBodyInputKet = editModal.querySelector('.modal-body #edit_ket');
      var modalBodyInputLokasi = editModal.querySelector('.modal-body #edit_lokasi');

      modalBodyInputId.value = id;
      modalBodyInputIdInput.value = idInput;
      modalBodyInputStatus.value = status;
      modalBodyInputFeedback.value = feedback;
      modalBodyInputNama.value = nama;
      modalBodyInputKet.value = ket;
      modalBodyInputLokasi.value = lokasi;
    });
  </script>
</body>

</html>