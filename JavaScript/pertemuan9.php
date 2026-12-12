<div id="jurusan">Teknologi</div>
<button id="tampil">Show</button>
<button id="sembunyi">Hide</button>
<a href="" target="_blank">Blank</a>
<a href="">Bukan blank</a>
<a href="">Acak</a>

<form action=""></form>
<input type="nama_txt" id="nama_id">
<button id="btn_simpan">Simpan</button>
<div id="result"></div>

<script type="text/javascript" src="jquery-4.1.0.js"></script>
<style>
    #jurusan {
        display: none;
    }
</style>
<script>
    $(document).ready(function() { // lebih modern  $(function() { ... })
        $("#tampil").mouseover(function(){
            $("#jurusan").html("Teknologi Informasi");
            $("#jurusan").show();
            $("a [target = '_blank']").show();
        })

        $("#sembunyi").mouseover(function() {
            $("#jurusan").hide();
            $("a [target = '_blank']").hide();
        })

         $("#btn_simpan").click(function(e) {
            e.preventDefault();
            var nama = $("#nama_id").val();
            if (nama == "") {
                $("#result").html("Data nama harus diisi!")
            } else {
                $("#result").html("Nama saya " + nama)
            }
            
        })
    });
</script>