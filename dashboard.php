<?php
include 'config.php';
$db = new Database();

if(isset($_POST['simpan'])){
    $tgl = $_POST['tanggal'];
    $jenis = $_POST['jenis'];
    $jumlah = $_POST['jumlah'];
    $ket = $_POST['keterangan'];

    $file = $_FILES['file']['name'];
    $tmp = $_FILES['file']['tmp_name'];

    if($file){
        move_uploaded_file($tmp, "uploads/".$file);
    }

    $db->conn->query("INSERT INTO transaksi 
    (tanggal, jenis, jumlah, keterangan, file) 
    VALUES ('$tgl','$jenis','$jumlah','$ket','$file')");

    header("Location: dashboard.php");
}

if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    $db->conn->query("DELETE FROM transaksi WHERE id='$id'");
    header("Location: dashboard.php");
}