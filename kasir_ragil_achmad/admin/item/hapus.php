<?php
require '../../koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $conn->query("DELETE FROM items WHERE id = '$id'");
    $_SESSION['notif'] = ['type'=>'success', 'msg'=>'Data berhasil dihapus!'];
    header("Location: index.php");
    exit;
}