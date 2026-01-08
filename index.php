<?php
require "config/db.php";

$sonuc = $baglanti->query("SELECT * FROM doktorlar");
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Doktor Listesi</title>
    <style>
        table {
            border-collapse: collapse;
            width: 60%;
        }
        th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
        }
        th {
            background: #eee;
        }
    </style>
</head>
<body>

<h2>Doktorlar</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Doktor Adı</th>
    </tr>

    <?php while ($satir = $sonuc->fetch_assoc()) { ?>
        <tr>
            <td><?= $satir["id"] ?></td>
            <td><?= $satir["ad_soyad"] ?></td>
        </tr>
    <?php } ?>
</table>
