
// 1. Validasi form & Manipulasi DOM (getElemenById & getElementByClassName)
function prosesData() {
    const nama = document.forms["formMhs"]["nama"].value;
    const nim = document.forms["formMhs"]["nim"].value;
    const pesanError = document.getElementById("pesan-error");

    if (nama == "" || nim == "") {
        pesanError.innerHTML = "Nama dan NIM tidak boleh kosong!";
        return false;
    }

    pesanError.innerHTML = "";
    document.getElementById("tampil-nama").innerHTML = nama;
    document.getElementById("tampil-nim").innerHTML = nim;

    const labels = document.getElementsByClassName("label-info");
    labels[0].style.color = "#2563eb"
    labels[1].style.color = "#2563eb"

    return false;
}

// 2. Event hover dengan parameter 'this'
function cekStatus(elemen, sedangHover) {
    if (sedangHover) {
        elemen.innerHTML = "Terverifikasi";
        elemen.style.backgroundColor = "#2563eb";
    } else {
        elemen.innerHTML = "Aktif";
        elemen.style.backgroundColor = "#16a34a";
    }
}

// 3. Event listener real-time untuk input color
const inputWarna = document.getElementById("warnakartu");
const kartu = document.getElementById("kartu-profil");

inputWarna.addEventListener("input", () => {
    kartu.style.backgroundColor = inputWarna.value;
});

// 4. Confirm, Operator Ternary, dan Remove Element
function hapusKartu() {
    const yakin = confirm("Yakin ingin menghapus kartu profil ini?");
    const info = yakin ? "Kartu berhasil dihapus." : "Penghapusan dibatalkan.";
    alert(info);

    if (yakin) {
        kartu.remove();
    }
}