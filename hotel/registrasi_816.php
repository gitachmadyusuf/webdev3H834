<!-- CSS KHUSUS STRUKTUR FOTO PROFIL RESPONSIF -->
<style>
    .profile-photo-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        margin-bottom: 25px;
        width: 100%;
    }

    /* Tampilan awal / default: BULAT MURNI */
    .profile-photo-836 {
        width: 130px;
        height: 130px;
        background-color: #5584c3;
        color: #000000;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
        transition: all 0.3s ease;
        overflow: hidden;
        border-radius: 50% !important;
        /* Bentuk lingkaran awal */
    }

    .profile-photo-836 img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: inherit;
    }

    /* KONDISI RESPONSIF KHUSUS: TEPAT PADA LEBAR LAYAR 200PX */
    @media (width: 200px) {

        /* FOTO BERUBAH MENJADI KOTAK SAKLEK DI 200PX */
        .profile-photo-836 {
            width: 130px;
            height: 170px;
            /* Rasio persegi panjang kotak profil */
            border-radius: 0% !important;
            /* Mengembalikan bentuk jadi kotak */
        }
    }
</style>

<div class="card-kelompok2" id="top-transaksi">

    <div class="profile-photo-container">
        <div class="profile-photo-836 mx-auto">
            <img src="img/luthfi.jpg" alt="Foto Profile">
        </div>
        <div class="mt-2 fw-bold text-uppercase" style="font-size: 14px; letter-spacing: 0.5px;">
            NIM: 2513010816
        </div>
    </div>

    <h2 class="h2-kelompok2">Registrasi Calon Tamu Hotel (NIM 816)</h2>
    <div class="landing-links-kelompok2">
        <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
            <a href="#data-registrasi" class="btn-link-kelompok2">Melihat Data Registrasi</a> |
        <?php endif; ?>
        <a href="#bantuan-registrasi" class="btn-link-kelompok2">Bantuan Form</a>
    </div>

    <form action="kelompok2.php?page=registrasi" method="POST" class="form-kelompok2">
        <div class="form-group-kelompok2">
            <label for="username_816_kelompok2">Nama Sesuai KTP</label>
            <input type="text" id="username_816_kelompok2" name="username_816_kelompok2" required>
        </div>

        <div class="form-group-kelompok2">
            <label for="ktp_816_kelompok2">No KTP</label>
            <input type="text" id="ktp_816_kelompok2" name="ktp_816_kelompok2" required>
        </div>

        <div class="form-group-kelompok2">
            <label for="date_816_kelompok2">Tanggal Registrasi</label>
            <input type="date" id="date_816" name="date_816_kelompok2" required>
        </div>

        <button type="submit" class="btn-submit-kelompok2">Check In</button>
    </form>
</div>

<!-- OUTPUT DATA REGISTRASI -->
<?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
    <div class="card-kelompok2" id="data-registrasi" style="margin-top: 20px;">
        <h3 class="h3-kelompok2">Data Pengunjung Terdaftar</h3>
        <table class="table-output-kelompok2">
            <tr>
                <th>Nama Lengkap</th>
                <td><?= $_POST['username_816_kelompok2']; ?></td>
            </tr>
            <tr>
                <th>Nomor KTP</th>
                <td><?= $_POST['ktp_816_kelompok2']; ?></td>
            </tr>
            <tr>
                <th>Tanggal Check-In</th>
                <td><?= $_POST['date_816_kelompok2']; ?></td>
            </tr>
        </table>
        <br>
        <a href="#top-registrasi" class="back-top-kelompok2">↑ Kembali ke Atas Form</a>
    </div>
<?php endif; ?>

<div class="card-kelompok2" id="bantuan-registrasi" style="margin-top: 20px;">
    <h3 class="h3-kelompok2">Bantuan Dokumen Registrasi</h3>
    <p>Gunakan kartu tanda pengenal resmi nasional (KTP) asli yang masih aktif guna memvalidasi kecocokan data administratif demi keamanan dan kenyamanan tamu selama menginap.</p>
    <br>
    <a href="#top-registrasi" class="back-top-kelompok2">↑ Kembali ke Atas Form</a>
</div>