<?php
session_start();
include 'koneksi.php';
if (isset($_SESSION['level']) && $_SESSION['level'] == 'admin') {
    header("location: index.html");
}

?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="icon" href="img/logo.png" type="image/x-icon" />
    <title>Siswa</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
        rel="stylesheet" />
    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" />

    <style>
        /* 1. SAMAKAN BACKGROUND UTAMA */
        body,
        html {
            background-color: #cdebda;
            color: #2d6647;
            font-family:
                "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            min-height: 100vh;
            overflow: hidden;
            height: 100%;
        }

        .glass-card {
            background-color: #2d6647;
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            height: 100%;
        }

        .wrapper {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            height: 90%;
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

        .table-scroll-container {
            max-height: calc(100vh - 300px);
            overflow-y: auto;
            scrollbar-width: thin;
        }

        input {
            height: 40px;
        }

        label {
            font-size: 17px;
        }

        button.btn-success {
            background-color: #7cb796;
            color: #253c30;
            font-size: 20px;
        }

        /* Navbar Atas */
        .navbar-glass {
            background-color: rgba(45, 102, 71, 0.8);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        footer {
            background-color: #2d6647;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding: 10px;
            flex-shrink: 0;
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
                            <strong>Siswa</strong>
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
                <div class="row g-4">
                    <div class="col-lg-5">
                        <div class="card glass-card rounded-4 p-4 h-10">
                            <h4 class="mb-3 text-white">Buat Pengaduan</h4>
                            <form action="Tambah_Aspirasi.php" method="POST">

                                <input type="hidden" name="nis" value="<?= $_SESSION['username']; ?>">

                                <div data-mdb-input-init class="form-outline mb-2">
                                    <label class="form-label text-white" for="formKategori">Kategori Pengajuan Aspirasi</label>
                                    <select name="kategori" id="formKategori" class="form-select form-select-lg">
                                        <option value="" hidden>Pilih Kategori</option>
                                        <option value=" 1">Fasilitas Sekolah</option>
                                        <option value="2">Kebersihan</option>
                                        <option value="3">Keamanan</option>
                                        <option value="4">Lainnya</option>
                                    </select>
                                </div>

                                <div data-mdb-input-init class="form-outline mb-3">
                                    <label class="form-label text-white" for="formLokasi">Lokasi</label>
                                    <input type="text" id="formLokasi" class="form-control" placeholder="Contoh: Gedung A" name="lokasi">
                                </div>

                                <div data-mdb-input-init class="form-outline mb-3">
                                    <label class="form-label text-white" for="formPesan">Keterangan</label>
                                    <textarea name="keterangan" class="form-control" id="formPesan" rows="4" placeholder="Jelaskan detail masalah..."></textarea>
                                </div>

                                <div class="d-grid gap-3">
                                    <button data-mdb type="submit" class="btn btn-success" name="simpan">Kirim Aspirasi</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="card glass-card rounded-4 p-4 h-100">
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
                                            <th>Status</th>
                                            <th>FeedBack</th>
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
                                                    <td>
                                                        <span class="badge border border-light text-white" <?= $data['status'] == 'Selesai' ? 'style="background-color: #7cb796;"' : '' ?>>
                                                            <?= !empty($data['status']) ? $data['status'] : 'Menunggu'; ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="badge  text-white">
                                                            <?= !empty($data['feedback']) ? $data['feedback'] : 'Belum ada feedback'; ?>
                                                        </span>
                                                    </td>
                                                </tr>
                                            <?php }
                                        } else { ?>
                                            <tr>
                                                <td colspan="5" class="text-center py-3">Belum ada laporan, silakan buat pengaduan</td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>


                </div>
            </main>
        </div>

        <footer class="text-center text-white">
            <small>© 2026 Aplikasi Pengaduan Sekolah - SMK RPL</small>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>