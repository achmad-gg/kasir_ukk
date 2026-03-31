<?php
require '../../koneksi.php';

if (isset($_POST['tambah'])) {
    $name = trim($_POST['name']);
    $conn->query("INSERT INTO categories (name) VALUES ('$name')");
    $_SESSION['notif'] = ['type' => 'success', 'msg' => 'Kategori berhasil disimpan!'];
    header("Location: index.php");
    exit;
}