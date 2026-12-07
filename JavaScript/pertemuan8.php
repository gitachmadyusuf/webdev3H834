<div id="nama_txt">Dia</div>
<div id="nomor_txt">4321</div>
<button onclick="return gantiTeks()">Change Text</button>
<button onclick="return cek_form()">Cek form</button>

<hr>
<form name="registrasi" onsubmit="return cek_form()">
    <label for="nama_depan">Nama Depan:</label>
    <input type="text" id="nama_depan" name="nama_depan" placeholder="Masukkan nama depan">
    <button type="submit">Cek form</button>
</form>

<script src="praktik.js"></script>