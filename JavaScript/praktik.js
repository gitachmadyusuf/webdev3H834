console.log('Halo pak!');
function gantiTeks() {
    document.getElementById("nama_txt").textContent = "Kamu";
    document.getElementById("nomor_txt").textContent = "1234";
    document.getElementById("nama_txt").style.color = "green";
}

function cek_form() {
    var nama = document.forms("registrasi")("nama_depan").value;
    if(nama == "") {
        alert("Nama tidak boleh kosong!")
        return false
    }
}