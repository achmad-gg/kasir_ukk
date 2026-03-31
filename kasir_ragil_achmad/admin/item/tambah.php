<?php 
require '../../koneksi.php';
if (isset($_POST['tambah'])) {
    $category_id = $_POST['category_id'];
    $name = trim($_POST['name']);
    $price = trim($_POST['price']);
    $stock = trim($_POST['stock']);

    $conn->query("INSERT INTO items (category_id, name, price, stock) VALUES ('$category_id', '$name', '$price', '$stock')");
    $_SESSION['notif'] = ['type' => 'success', 'msg' => 'Item berhasil disimpan!'];
    header("Location: index.php");
    exit;
}