<?php 
include "komponen/nav.php";

$page = isset($_GET['page']) ? $_GET['page'] : 'beranda';

if ($page == "beranda") {
    include "page/home.php";
} elseif ($page == "identitas") {
    include "page/identitas.php";
}elseif ($page == "galeri") {
    include "page/galeri.php";
}elseif ($page == "vm") {
    include "page/vm.php";
}elseif ($page == "ekskul") {
    include "page/ekskul.php";
}elseif ($page == "berita1") {
    include "page/berita1.php";
}
else {
    echo "<h5>Halaman tidak ditemukan</h5>";
}

include "komponen/footer.php";
?>