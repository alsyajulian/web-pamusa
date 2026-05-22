<?php
// ==================== SESSION CHECK ====================
session_start();
if (!isset($_SESSION['username'])) {
    // Belum login, lempar ke halaman login
    header("Location: login.php?pesan=belum_login");
    exit();
}

// Ambil level user yang login
 $level = $_SESSION['level'];

// Include koneksi database
include 'koneksi.php';

// Pesan dari proses CRUD
 $pesan = isset($_GET['pesan']) ? $_GET['pesan'] : '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - SMK Negeri 4 Bogor</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        body { background-color: #f4f6f9; }
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, #343a40 0%, #212529 100%);
            color: white;
            padding: 20px;
            position: fixed;
            width: 250px;
            overflow-y: auto;
        }
        .sidebar .logo {
            text-align: center;
            padding: 20px 0;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 20px;
        }
        .sidebar .logo h4 { font-weight: bold; margin: 0; }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 5px;
            transition: all 0.3s;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: rgba(255,255,255,0.15);
            color: white;
        }
        .sidebar .nav-link i { margin-right: 10px; font-size: 1.1rem; }
        .sidebar .nav-link.disabled {
            color: rgba(255,255,255,0.3);
            pointer-events: none;
        }
        .main-content { margin-left: 250px; padding: 30px; }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }
        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 12px 12px 0 0 !important;
            font-weight: 600;
        }
        .table thead { background-color: #343a40; color: white; }
        .btn-action { padding: 5px 10px; font-size: 0.85rem; }
        .stat-card {
            border-radius: 12px;
            padding: 20px;
            color: white;
            margin-bottom: 20px;
        }
        .stat-card.kelas { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .stat-card.siswa { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
        .stat-card.akun { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
        .section-title { display: none; }
        .section-title.show { display: block; }
        .modal-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .modal-header .btn-close { filter: invert(1); }
        .badge-level {
            font-size: 0.75rem;
            padding: 5px 10px;
            border-radius: 20px;
        }
        .no-access-card {
            text-align: center;
            padding: 60px 20px;
        }
        .no-access-card i {
            font-size: 4rem;
            color: #dc3545;
        }
    </style>
</head>
<body>

    <!-- ==================== SIDEBAR ==================== -->
    <div class="sidebar">
        <div class="logo">
            <i class="bi bi-building" style="font-size: 2rem;"></i>
            <h4 class="mt-2">SMK Negeri 4</h4>
            <!-- Badge Level User yang Login -->
            <?php 
            if ($level == 'Admin')      $badge_color = 'danger';
            elseif ($level == 'Kelas')  $badge_color = 'primary';
            else                        $badge_color = 'info';
            ?>
            <span class="badge badge-level bg-<?php echo $badge_color; ?>">
                <?php echo $level; ?>
            </span>
        </div>
        
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link active" href="#" onclick="showSection('dashboard')">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>

            <!-- MENU DATA KELAS -->
            <?php if ($level == 'Admin' || $level == 'Kelas'): ?>
            <li class="nav-item">
                <a class="nav-link" href="#" onclick="showSection('kelas')">
                    <i class="bi bi-building"></i> Data Kelas
                </a>
            </li>
            <?php else: ?>
            <li class="nav-item">
                <a class="nav-link disabled" href="#">
                    <i class="bi bi-building"></i> Data Kelas <i class="bi bi-lock-fill" style="font-size:0.7rem"></i>
                </a>
            </li>
            <?php endif; ?>

            <!-- MENU DATA SISWA -->
            <?php if ($level == 'Admin' || $level == 'Kelas'): ?>
            <li class="nav-item">
                <a class="nav-link" href="#" onclick="showSection('siswa')">
                    <i class="bi bi-people"></i> Data Siswa
                </a>
            </li>
            <?php else: ?>
            <li class="nav-item">
                <a class="nav-link disabled" href="#">
                    <i class="bi bi-people"></i> Data Siswa <i class="bi bi-lock-fill" style="font-size:0.7rem"></i>
                </a>
            </li>
            <?php endif; ?>

            <!-- MENU DATA AKUN (HANYA ADMIN) -->
            <?php if ($level == 'Admin'): ?>
            <li class="nav-item">
                <a class="nav-link" href="#" onclick="showSection('akun')">
                    <i class="bi bi-person-gear"></i> Data Akun
                </a>
            </li>
            <?php else: ?>
            <li class="nav-item">
                <a class="nav-link disabled" href="#">
                    <i class="bi bi-person-gear"></i> Data Akun <i class="bi bi-lock-fill" style="font-size:0.7rem"></i>
                </a>
            </li>
            <?php endif; ?>

            <hr style="border-color: rgba(255,255,255,0.1);">
            <li class="nav-item">
                <a class="nav-link" href="index.html">
                    <i class="bi bi-globe"></i> Lihat Website
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-danger" href="logout.php">
                    <i class="bi bi-box-arrow-left"></i> Logout
                </a>
            </li>
        </ul>
    </div>

    <!-- ==================== MAIN CONTENT ==================== -->
    <div class="main-content">
        
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="mb-0">Admin Panel</h3>
                <small class="text-muted">
                    SMK Negeri 4 Bogor &mdash; 
                    Login sebagai: <strong><?php echo $_SESSION['username']; ?></strong> 
                    (<?php echo $level; ?>)
                </small>
            </div>
            <a href="logout.php" class="btn btn-outline-danger btn-sm">
                <i class="bi bi-box-arrow-left"></i> Logout
            </a>
        </div>

        <!-- ==================== PESAN SUKSES/ERROR ==================== -->
        <?php if ($pesan != ''): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle"></i> <?php echo $pesan; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <!-- ==================== DASHBOARD ==================== -->
        <div id="section-dashboard" class="section-title show">
            <?php
            $total_kelas = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM kelas"));
            $total_siswa = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM siswa"));
            $total_akun  = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM akun"));
            ?>
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="stat-card kelas">
                        <i class="bi bi-building" style="font-size: 2rem;"></i>
                        <h3 class="mt-2 mb-0"><?php echo $total_kelas; ?></h3>
                        <small>Total Kelas</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="stat-card siswa">
                        <i class="bi bi-people" style="font-size: 2rem;"></i>
                        <h3 class="mt-2 mb-0"><?php echo $total_siswa; ?></h3>
                        <small>Total Siswa</small>
                    </div>
                </div>
                <!-- Kartu Akun Hanya Tampil untuk Admin -->
                <?php if ($level == 'Admin'): ?>
                <div class="col-md-4">
                    <div class="stat-card akun">
                        <i class="bi bi-person-gear" style="font-size: 2rem;"></i>
                        <h3 class="mt-2 mb-0"><?php echo $total_akun; ?></h3>
                        <small>Total Akun</small>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Pesan Berbeda Berdasarkan Level -->
            <div class="card">
                <div class="card-body text-center p-5">
                    <?php if ($level == 'Admin'): ?>
                        <i class="bi bi-shield-check" style="font-size: 4rem; color: #dc3545;"></i>
                        <h4 class="mt-3">Selamat Datang, Admin</h4>
                        <p class="text-muted">Anda memiliki akses penuh ke semua menu.<br>Kelola Data Kelas, Siswa, dan Akun.</p>
                    <?php elseif ($level == 'Kelas'): ?>
                        <i class="bi bi-person-workspace" style="font-size: 4rem; color: #0d6efd;"></i>
                        <h4 class="mt-3">Selamat Datang, Wali Kelas</h4>
                        <p class="text-muted">Anda memiliki akses ke <strong>Data Kelas</strong> dan <strong>Data Siswa</strong>.<br>Menu Data Akun dikunci untuk Admin saja.</p>
                    <?php else: ?>
                        <i class="bi bi-person" style="font-size: 4rem; color: #0dcaf0;"></i>
                        <h4 class="mt-3">Selamat Datang, Siswa</h4>
                        <p class="text-muted">Anda hanya dapat melihat Dashboard.<br>Menu Data Kelas, Siswa, dan Akun dikunci.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- ==================== DATA KELAS (Hanya Admin & Kelas) ==================== -->
        <div id="section-kelas" class="section-title">
            <?php if ($level == 'Siswa'): ?>
                <div class="card">
                    <div class="card-body no-access-card">
                        <i class="bi bi-shield-lock"></i>
                        <h4 class="mt-3 text-danger">Akses Ditolak</h4>
                        <p class="text-muted">Menu Data Kelas hanya bisa diakses oleh <strong>Admin</strong> dan <strong>Wali Kelas</strong>.</p>
                    </div>
                </div>
            <?php else: ?>
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-building"></i> DATA KELAS</span>
                    <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#modalKelas" onclick="resetFormKelas()">
                        <i class="bi bi-plus-circle"></i> Tambah Kelas
                    </button>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th width="50">No</th>
                                <th>Nama Kelas</th>
                                <th>Jurusan</th>
                                <th>Wali Kelas</th>
                                <th width="150">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $data_kelas = mysqli_query($koneksi, "SELECT * FROM kelas ORDER BY id_kelas DESC");
                            while ($k = mysqli_fetch_array($data_kelas)) {
                            ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $k['nama_kelas']; ?></td>
                                <td><?php echo $k['jurusan']; ?></td>
                                <td><?php echo $k['wali_kelas']; ?></td>
                                <td>
                                    <button class="btn btn-warning btn-action" data-bs-toggle="modal" data-bs-target="#modalKelas"
                                        onclick="editKelas(<?php echo $k['id_kelas']; ?>, '<?php echo $k['nama_kelas']; ?>', '<?php echo $k['jurusan']; ?>', '<?php echo $k['wali_kelas']; ?>')">
                                        <i class="bi bi-pencil"></i> Edit
                                    </button>
                                    <button class="btn btn-danger btn-action" onclick="hapusKelas(<?php echo $k['id_kelas']; ?>)">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- ==================== DATA SISWA (Hanya Admin & Kelas) ==================== -->
        <div id="section-siswa" class="section-title">
            <?php if ($level == 'Siswa'): ?>
                <div class="card">
                    <div class="card-body no-access-card">
                        <i class="bi bi-shield-lock"></i>
                        <h4 class="mt-3 text-danger">Akses Ditolak</h4>
                        <p class="text-muted">Menu Data Siswa hanya bisa diakses oleh <strong>Admin</strong> dan <strong>Wali Kelas</strong>.</p>
                    </div>
                </div>
            <?php else: ?>
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-people"></i> DATA SISWA</span>
                    <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#modalSiswa" onclick="resetFormSiswa()">
                        <i class="bi bi-plus-circle"></i> Tambah Siswa
                    </button>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th width="50">No</th>
                                <th>NIS</th>
                                <th>Nama Siswa</th>
                                <th>Kelas</th>
                                <th>Jenis Kelamin</th>
                                <th>Tempat, Tgl Lahir</th>
                                <th width="150">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $data_siswa = mysqli_query($koneksi, "SELECT siswa.*, kelas.nama_kelas 
                                                                FROM siswa 
                                                                JOIN kelas ON siswa.id_kelas = kelas.id_kelas 
                                                                ORDER BY siswa.id_siswa DESC");
                            while ($s = mysqli_fetch_array($data_siswa)) {
                                $tgl = date('d-m-Y', strtotime($s['tgl_lahir']));
                            ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $s['nis']; ?></td>
                                <td><?php echo $s['nama_siswa']; ?></td>
                                <td><?php echo $s['nama_kelas']; ?></td>
                                <td><?php echo $s['jenis_kelamin']; ?></td>
                                <td><?php echo $s['tempat_lahir'] . ', ' . $tgl; ?></td>
                                <td>
                                    <button class="btn btn-warning btn-action" data-bs-toggle="modal" data-bs-target="#modalSiswa"
                                        onclick="editSiswa(
                                            <?php echo $s['id_siswa']; ?>,
                                            '<?php echo $s['nis']; ?>',
                                            '<?php echo $s['nama_siswa']; ?>',
                                            <?php echo $s['id_kelas']; ?>,
                                            '<?php echo $s['jenis_kelamin']; ?>',
                                            '<?php echo $s['tempat_lahir']; ?>',
                                            '<?php echo $s['tgl_lahir']; ?>'
                                        )">
                                        <i class="bi bi-pencil"></i> Edit
                                    </button>
                                    <button class="btn btn-danger btn-action" onclick="hapusSiswa(<?php echo $s['id_siswa']; ?>)">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- ==================== DATA AKUN (HANYA ADMIN) ==================== -->
        <div id="section-akun" class="section-title">
            <?php if ($level != 'Admin'): ?>
                <div class="card">
                    <div class="card-body no-access-card">
                        <i class="bi bi-shield-lock"></i>
                        <h4 class="mt-3 text-danger">Akses Ditolak</h4>
                        <p class="text-muted">Menu Data Akun <strong>HANYA bisa diakses oleh Admin</strong>.<br>Level Anda: <span class="badge bg-<?php echo $badge_color; ?>"><?php echo $level; ?></span></p>
                    </div>
                </div>
            <?php else: ?>
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-person-gear"></i> DATA AKUN</span>
                    <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#modalAkun" onclick="resetFormAkun()">
                        <i class="bi bi-plus-circle"></i> Tambah Akun
                    </button>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th width="50">No</th>
                                <th>Username</th>
                                <th>Password</th>
                                <th>Level</th>
                                <th>Status</th>
                                <th width="150">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $data_akun = mysqli_query($koneksi, "SELECT * FROM akun ORDER BY id_akun DESC");
                            while ($a = mysqli_fetch_array($data_akun)) {
                                if ($a['level'] == 'Admin')      $badge = 'bg-danger';
                                elseif ($a['level'] == 'Kelas')  $badge = 'bg-primary';
                                else                              $badge = 'bg-info';

                                if ($a['status'] == 'Aktif')     $status = 'bg-success';
                                else                              $status = 'bg-secondary';
                            ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo $a['username']; ?></td>
                                <td>••••••••</td>
                                <td><span class="badge <?php echo $badge; ?>"><?php echo $a['level']; ?></span></td>
                                <td><span class="badge <?php echo $status; ?>"><?php echo $a['status']; ?></span></td>
                                <td>
                                    <button class="btn btn-warning btn-action" data-bs-toggle="modal" data-bs-target="#modalAkun"
                                        onclick="editAkun(
                                            <?php echo $a['id_akun']; ?>,
                                            '<?php echo $a['username']; ?>',
                                            '<?php echo $a['password']; ?>',
                                            '<?php echo $a['level']; ?>',
                                            '<?php echo $a['status']; ?>'
                                        )">
                                        <i class="bi bi-pencil"></i> Edit
                                    </button>
                                    <button class="btn btn-danger btn-action" onclick="hapusAkun(<?php echo $a['id_akun']; ?>)">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>
        </div>

    </div><!-- End Main Content -->


    <!-- ==================== MODAL KELAS ==================== -->
    <div class="modal fade" id="modalKelas" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-building"></i> Form Kelas</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="proses_kelas.php" method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="id_kelas" id="id_kelas">
                        <div class="mb-3">
                            <label class="form-label">Nama Kelas</label>
                            <input type="text" name="nama_kelas" id="nama_kelas" class="form-control" placeholder="Contoh: XII PPLG 1" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jurusan</label>
                            <select name="jurusan" id="jurusan" class="form-select" required>
                                <option value="">-- Pilih Jurusan --</option>
                                <option value="PPLG">PPLG</option>
                                <option value="TJKT">TJKT</option>
                                <option value="TPFL">TPFL</option>
                                <option value="TO">TO</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Wali Kelas</label>
                            <input type="text" name="wali_kelas" id="wali_kelas" class="form-control" placeholder="Contoh: Budi Santoso, S.Kom" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="simpan_kelas" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ==================== MODAL SISWA ==================== -->
    <div class="modal fade" id="modalSiswa" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-people"></i> Form Siswa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="proses_siswa.php" method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="id_siswa" id="id_siswa">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">NIS</label>
                                <input type="text" name="nis" id="nis" class="form-control" placeholder="Contoh: 2024001" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Siswa</label>
                                <input type="text" name="nama_siswa" id="nama_siswa" class="form-control" placeholder="Contoh: Ahmad Fauzi" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kelas</label>
                                <select name="id_kelas" id="id_kelas_siswa" class="form-select" required>
                                    <option value="">-- Pilih Kelas --</option>
                                    <?php
                                    $kelas = mysqli_query($koneksi, "SELECT * FROM kelas ORDER BY nama_kelas");
                                    while ($k = mysqli_fetch_array($kelas)) {
                                        echo "<option value='".$k['id_kelas']."'>".$k['nama_kelas']."</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Jenis Kelamin</label>
                                <select name="jenis_kelamin" id="jenis_kelamin" class="form-select" required>
                                    <option value="">-- Pilih --</option>
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" id="tempat_lahir" class="form-control" placeholder="Contoh: Bogor" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Tanggal Lahir</label>
                                <input type="date" name="tgl_lahir" id="tgl_lahir" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="simpan_siswa" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ==================== MODAL AKUN ==================== -->
    <div class="modal fade" id="modalAkun" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-person-gear"></i> Form Akun</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="proses_akun.php" method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="id_akun" id="id_akun">
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" id="username" class="form-control" placeholder="Contoh: admin" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="text" name="password" id="password" class="form-control" placeholder="Contoh: admin123" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Level</label>
                            <select name="level" id="level" class="form-select" required>
                                <option value="">-- Pilih Level --</option>
                                <option value="Admin">Admin</option>
                                <option value="Kelas">Kelas</option>
                                <option value="Siswa">Siswa</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" id="status_akun" class="form-select" required>
                                <option value="Aktif">Aktif</option>
                                <option value="Nonaktif">Nonaktif</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="simpan_akun" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    function showSection(section) {
        document.querySelectorAll('.section-title').forEach(el => el.classList.remove('show'));
        document.querySelectorAll('.sidebar .nav-link').forEach(el => el.classList.remove('active'));
        document.getElementById('section-' + section).classList.add('show');
        event.currentTarget.classList.add('active');
        event.preventDefault();
    }

    function resetFormKelas() {
        document.getElementById('id_kelas').value = '';
        document.getElementById('nama_kelas').value = '';
        document.getElementById('jurusan').value = '';
        document.getElementById('wali_kelas').value = '';
    }
    function resetFormSiswa() {
        document.getElementById('id_siswa').value = '';
        document.getElementById('nis').value = '';
        document.getElementById('nama_siswa').value = '';
        document.getElementById('id_kelas_siswa').value = '';
        document.getElementById('jenis_kelamin').value = '';
        document.getElementById('tempat_lahir').value = '';
        document.getElementById('tgl_lahir').value = '';
    }
    function resetFormAkun() {
        document.getElementById('id_akun').value = '';
        document.getElementById('username').value = '';
        document.getElementById('password').value = '';
        document.getElementById('level').value = '';
        document.getElementById('status_akun').value = 'Aktif';
    }

    function editKelas(id, nama, jurusan, wali) {
        document.getElementById('id_kelas').value = id;
        document.getElementById('nama_kelas').value = nama;
        document.getElementById('jurusan').value = jurusan;
        document.getElementById('wali_kelas').value = wali;
    }
    function editSiswa(id, nis, nama, kelas, jk, tempat, tgl) {
        document.getElementById('id_siswa').value = id;
        document.getElementById('nis').value = nis;
        document.getElementById('nama_siswa').value = nama;
        document.getElementById('id_kelas_siswa').value = kelas;
        document.getElementById('jenis_kelamin').value = jk;
        document.getElementById('tempat_lahir').value = tempat;
        document.getElementById('tgl_lahir').value = tgl;
    }
    function editAkun(id, user, pass, level, status) {
        document.getElementById('id_akun').value = id;
        document.getElementById('username').value = user;
        document.getElementById('password').value = pass;
        document.getElementById('level').value = level;
        document.getElementById('status_akun').value = status;
    }

    function hapusKelas(id) {
        Swal.fire({
            title: 'Hapus Data Kelas?', text: 'Data yang dihapus tidak bisa dikembalikan!',
            icon: 'warning', showCancelButton: true,
            confirmButtonColor: '#d33', cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!'
        }).then((result) => {
            if (result.isConfirmed) { window.location.href = 'proses_kelas.php?hapus=' + id; }
        });
    }
    function hapusSiswa(id) {
        Swal.fire({
            title: 'Hapus Data Siswa?', text: 'Data yang dihapus tidak bisa dikembalikan!',
            icon: 'warning', showCancelButton: true,
            confirmButtonColor: '#d33', cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!'
        }).then((result) => {
            if (result.isConfirmed) { window.location.href = 'proses_siswa.php?hapus=' + id; }
        });
    }
    function hapusAkun(id) {
        Swal.fire({
            title: 'Hapus Data Akun?', text: 'Data yang dihapus tidak bisa dikembalikan!',
            icon: 'warning', showCancelButton: true,
            confirmButtonColor: '#d33', cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!'
        }).then((result) => {
            if (result.isConfirmed) { window.location.href = 'proses_akun.php?hapus=' + id; }
        });
    }
    </script>
</body>
</html>