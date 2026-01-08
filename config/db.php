<?php
$baglanti = new mysqli("localhost", "root", "", "parisdent_db");

if ($baglanti->connect_error) {
    die("Veritabanı bağlantı hatası: " . $baglanti->connect_error);
}
?>

