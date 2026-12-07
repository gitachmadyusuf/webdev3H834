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

<div class="card-kelompok2" id="top-kamar">

    <!-- KOMPONEN FOTO PROFIL DI BAGIAN ATAS FORM -->
    <div class="profile-photo-container">
        <div class="profile-photo-836 mx-auto">
            <!-- Memuat file kado.png lokal yang sudah ada dalam folder proyek -->
            <img src="marisa.jpeg" alt="Foto Profile">
        </div>
        <div class="mt-2 fw-bold text-uppercase" style="font-size: 14px; letter-spacing: 0.5px;">
            NIM: 2513010836
        </div>
    </div>

    <h2 class="h2-kelompok2">Input Kamar Hotel Baru (NIM 836)</h2>
    <div class="landing-links-kelompok2">
        <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
            <a href="#data-kamar836" class="btn-link-kelompok2">Melihat Hasil Input 836</a> |
        <?php endif; ?>
        <a href="#bantuan-kamar836" class="btn-link-kelompok2">Bantuan Form 836</a>
    </div>

    <form action="kelompok2.php?page=kamar" method="POST" class="form-kelompok2">
        <div class="form-group-kelompok2">
            <label for="nomor_kamar_836">Nomor Kamar</label>
            <input type="text" id="nomor_kamar_836" name="nomor_kamar_836" required placeholder="Contoh: 101, A-05">
        </div>

        <div class="form-group-kelompok2">
            <label for="tipe_kamar_836">Tipe Kamar</label>
            <select id="tipe_kamar_836" name="tipe_kamar_836" required>
                <option value="" disabled selected>-- Pilih Tipe Kamar --</option>
                <option value="Reguler">Reguler</option>
                <option value="VIP">VIP</option>
                <option value="VVIP">VVIP</option>
                <option value="Paket Keluarga">Paket Keluarga</option>
                <option value="Paket Double Bad">Paket Double Bad</option>
            </select>
        </div>

        <div class="form-group-kelompok2">
            <label>Fasilitas Kamar</label>
            <div class="checkbox-group-kelompok2">
                <div class="checkbox-item-kelompok2">
                    <input type="checkbox" id="f_AC_836" name="fasilitas_836[]" value="AC">
                    <label for="f_AC_836">AC</label>
                </div>
                <div class="checkbox-item-kelompok2">
                    <input type="checkbox" id="f_Free_WiFi_836" name="fasilitas_836[]" value="Free WiFi">
                    <label for="f_Free_WiFi_836">Free WiFi</label>
                </div>
                <div class="checkbox-item-kelompok2">
                    <input type="checkbox" id="f_TV_Kabel_836" name="fasilitas_836[]" value="TV Kabel">
                    <label for="f_TV_Kabel_836">TV Kabel</label>
                </div>
                <div class="checkbox-item-kelompok2">
                    <input type="checkbox" id="f_Mini_Bar_836" name="fasilitas_836[]" value="Mini Bar">
                    <label for="f_Mini_Bar_836">Mini Bar</label>
                </div>
                <div class="checkbox-item-kelompok2">
                    <input type="checkbox" id="f_Bathtub_836" name="fasilitas_836[]" value="Bathtub">
                    <label for="f_Bathtub_836">Bathtub</label>
                </div>
                <div class="checkbox-item-kelompok2">
                    <input type="checkbox" id="f_Breakfast_836" name="fasilitas_836[]" value="Breakfast">
                    <label for="f_Breakfast_836">Breakfast</label>
                </div>
            </div>
        </div>

        <div class="form-group-kelompok2">
            <label for="harga_kamar_836">Harga Kamar / malam</label>
            <input type="number" id="harga_kamar_836" name="harga_kamar_836" required placeholder="Contoh: 100000">
        </div>

        <button type="submit" class="btn-submit-kelompok2">Simpan Data Kamar</button>
    </form>
</div>

<!-- OUTPUT DATA POST -->
<?php if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nomor_kamar_836'])): ?>
    <div class="card-kelompok2" id="data-kamar836" style="margin-top: 20px;">
        <h3 class="h3-kelompok2">Data Kamar yang Diinput</h3>
        <table class="table-output-kelompok2">
            <tr>
                <th>Nomor Kamar</th>
                <td><?= htmlspecialchars($_POST['nomor_kamar_836']); ?></td>
            </tr>
            <tr>
                <th>Tipe Kamar</th>
                <td><?= htmlspecialchars($_POST['tipe_kamar_836']); ?></td>
            </tr>
            <tr>
                <th>Fasilitas</th>
                <td>
                    <?php
                    if (isset($_POST['fasilitas_836']) && is_array($_POST['fasilitas_836'])) {
                        $hasil_fasilitas = "";
                        $total_item = count($_POST['fasilitas_836']);
                        $indeks = 0;

                        // MENYATUKAN ARRAY SATU PER SATU SEBAGAI PENGGANTI IMPLODE
                        foreach ($_POST['fasilitas_836'] as $item) {
                            $hasil_fasilitas .= htmlspecialchars($item);
                            $indeks++;

                            // Tambahkan tanda koma dan spasi jika bukan elemen terakhir
                            if ($indeks < $total_item) {
                                $hasil_fasilitas .= ", ";
                            }
                        }
                        echo $hasil_fasilitas;
                    } else {
                        echo 'Tidak ada';
                    }
                    ?>
                </td>
            </tr>
            <tr>
                <th>Harga per Malam</th>
                <td>Rp <?= number_format($_POST['harga_kamar_836'], 0, ',', '.'); ?></td>
            </tr>
        </table>
        <br>
        <a href="#top-kamar" class="back-top-kelompok2">Kembali ke Atas Form 836</a>
    </div>
<?php endif; ?>

<!-- ANCHOR LANDING PAGE BANTUAN -->
<div class="card-kelompok2" id="bantuan-kamar836" style="margin-top: 20px;">
    <h3 class="h3-kelompok2">Bantuan Cara Menginput Data Kamar</h3>
    <p><strong>Nomor Kamar:</strong> Isikan nomor identifikasi kamar secara unik (angka atau kombinasi huruf).</p>
    <p><strong>Tipe Kamar:</strong> Pilih salah satu opsi kelas kamar yang tersedia pada dropdown menu.</p>
    <p><strong>Fasilitas Kamar:</strong> Centang satu atau beberapa kotak fasilitas pendukung kamar tidur.</p>
    <br>
    <a href="#top-kamar" class="back-top-kelompok2">Kembali ke Atas Form 836</a>
</div>