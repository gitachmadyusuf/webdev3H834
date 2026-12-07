console.log("Halo pak!");

function gantiTeks() {
  document.getElementById("nama_txt").textContent = "Kamu";
  document.getElementById("nomor_txt").textContent = "1234";
  document.getElementById("nama_txt").style.color = "green";
}

function cek_form() {
  // Kurung siku [] untuk akses form dan nama input
  var nama = document.forms["registrasi"]["nama_depan"].value;
  var wadahHasil = document.getElementById("hasil");

  if (nama == "") {
    wadahHasil.innerHTML = "Nama tidak boleh kosong!";
    wadahHasil.style.color = "red";
    return false; // menahan agar halaman tidak pindah
  } else {
    wadahHasil.innerHTML = 'Data ' +'"' + nama + '"' + ' berhasil dikirim!';
    wadahHasil.style.color = "green";
    return false; // menahan agar halaman tidak pindah
  }
}