<?php 
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

define("DB_HOST", "localhost");
define("DB_USER", "root");
define("DB_PASS", "");
define("DB_NAME", "kasir_achmad");

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die("Koneksi gagal: ". $conn->connect_error);
}

$base_url = "http://localhost/kasir_ragil_achmad/";
