<?php
// Mengambil halaman dari parameter GET, default ke halaman 'home'
$page = isset($_GET['page']) ? $_GET['page'] : 'home';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Hotel Kelompok 2</title>
    <!-- MENGINTEGRASIKAN BOOTSTRAP 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="kelompok2.css">
</head>

<body class="body-kelompok2 bg-light">

    <!-- LAYOUT LEBAR PENUH (CONTAINER-FLUID) -->
    <div class="container-fluid py-4">

        <!-- MENGGUNAKAN ROW RESPONSIF (FLEX-WRAP ALAMI BOOTSTRAP) -->
        <div class="row g-3">

            <!-- ========================================== -->
            <!-- 1. KOLOM KIRI: SIDEBAR (Menu = col-md-2)   -->
            <!-- ========================================== -->
            <div class="col-3  mb-3">
                <div class="card p-3 shadow-sm border-0 bg-dark text-white h-100" style="border-radius: 12px; min-height: 85vh;">
                    <h2 class="h5 text-center mb-4 py-2 border-bottom title-sidebar-kelompok2">Hotel Kelompok 2</h2>

                    <ul class="nav nav-pills flex-column mb-auto menu-kelompok2">
                        <li class="nav-item mb-2">
                            <a href="kelompok2.php?page=home" class="nav-link text-white <?= $page == 'home' ? 'active bg-primary' : '' ?>">
                                Beranda
                            </a>
                        </li>
                        <li class="nav-item mb-2">
                            <a href="kelompok2.php?page=kamar" class="nav-link text-white <?= $page == 'kamar' ? 'active bg-primary' : '' ?>">
                                Input Kamar (836)
                            </a>
                        </li>
                        <li class="nav-item mb-2">
                            <a href="kelompok2.php?page=transaksi" class="nav-link text-white <?= $page == 'transaksi' ? 'active bg-primary' : '' ?>">
                                Input Transaksi (834)
                            </a>
                        </li>
                        <li class="nav-item mb-2">
                            <a href="kelompok2.php?page=registrasi" class="nav-link text-white <?= $page == 'registrasi' ? 'active bg-primary' : '' ?>">
                                Registrasi Tamu (816)
                            </a>
                        </li>
                        <li class="nav-item mb-2">
                            <a href="kelompok2.php?page=galeri" class="nav-link text-white <?= $page == 'galeri' ? 'active bg-primary' : '' ?>">
                                Galeri
                            </a>
                        </li>
                    </ul>

                    <div class="text-center pt-3 border-top mt-4 footer-sidebar-kelompok2 text-muted" style="font-size: 11px;">
                        <p class="mb-0">STMIK AMIKOM SURAKARTA</p>
                    </div>
                </div>
            </div>


            <!-- ========================================== -->
            <!-- 2. KOLOM TENGAH: KONTEN (Inti = col-md-7)  -->
            <!-- ========================================== -->
            <div class="col-6  mb-3">
                <div class="card p-4 shadow-sm border-0 h-100" style="border-radius: 12px; min-height: 85vh;">
                    <?php
                    if ($page == 'home') {
                    ?>
                        <!-- LANDING PAGE UTAMA -->
                        <div class="card-kelompok2 mb-4" id="top-home">
                            <h1 class="h3 fw-bold text-dark mb-3 h1-kelompok2">Selamat Datang di Sistem Manajemen Hotel Kelompok 2</h1>
                            <p class="text-secondary">Gunakan menu di sebelah kiri untuk mengakses modul input data kamar, transaksi reservasi, atau registrasi calon tamu hotel.</p>
                        </div>

                        <div class="border-top pt-3 text-muted">
                            <small>Silakan pilih aksi pada menu navigasi untuk mengelola data operasional hotel secara real-time.</small>
                        </div>

                    <?php
                    } elseif ($page == 'galeri') {
                        include("galeri.php");
                    }
                    // Struktur kontrol include dinamis
                    elseif ($page == 'kamar') {
                        include("kamar_836.php");
                    } elseif ($page == 'transaksi') {
                        include("transaksi_834.php");
                    } elseif ($page == 'registrasi') {
                        include("registrasi_816.php");
                    }
                    ?>
                </div>
            </div>


            <!-- ========================================== -->
            <!-- 3. KOLOM KANAN: PETUNJUK (Kanan = col-md-3)-->
            <!-- ========================================== -->
            <div class="col-3 mb-3">
                <div class="card p-4 shadow-sm border-0 bg-secondary bg-opacity-10 border-start border-secondary border-3 h-100" style="border-radius: 12px; min-height: 85vh;">
                    <h3 class="h5 fw-bold text-secondary-emphasis mb-4 h3-kelompok2">Petunjuk Penggunaan</h3>

                    <ol class="list-unstyled list-bantuan-kelompok2" style="padding-left: 0;">
                        <li class="mb-4">
                            <h6 class="fw-bold mb-1 text-dark" style="font-size: 14px;">1. Input Kamar Hotel (NIM 836)</h6>
                            <p class="text-secondary small mb-0" style="font-size: 12.5px; line-height: 1.4;">Digunakan oleh administrator untuk memasukkan data kamar baru beserta tipe dan fasilitas penunjang.</p>
                        </li>
                        <li class="mb-4">
                            <h6 class="fw-bold mb-1 text-dark" style="font-size: 14px;">2. Input Transaksi (NIM 834)</h6>
                            <p class="text-secondary small mb-0" style="font-size: 12.5px; line-height: 1.4;">Digunakan oleh bagian kasir/resepsionis untuk menghitung total bayar sewa kamar hotel berdasarkan jumlah malam.</p>
                        </li>
                        <li class="mb-4">
                            <h6 class="fw-bold mb-1 text-dark" style="font-size: 14px;">3. Registrasi Tamu (NIM 816)</h6>
                            <p class="text-secondary small mb-0" style="font-size: 12.5px; line-height: 1.4;">Digunakan untuk mendata identitas lengkap pengunjung saat proses check-in awal.</p>
                        </li>
                    </ol>
                </div>
            </div>

        </div> <!-- /row -->
    </div> <!-- /container-fluid -->

    <!-- BOOTSTRAP JS BUNDLE -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"></script>
</body>

</html>