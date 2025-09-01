<?php
$server = "localhost";
$user = "root";
$password ="";
$nama_db = "laysad";

$koneksi = mysqli_connect("localhost","root","","laysad");

if( !$koneksi){
    die("Gagal terhubung dengan database:" .mysqli_connect_error());
}

?>
