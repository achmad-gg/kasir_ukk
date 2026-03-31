<?php
require '../../koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $conn->query("DELETE FROM categories WHERE id = '$id'");
    header("Location: index.php");
    exit;
}