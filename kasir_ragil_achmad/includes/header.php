<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Kasir Sumber Rejeki' ?></title>

    <link rel="stylesheet" href="../bootstrap/css/">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', sans-serif;
        }

        .sidebar {
            min-height: 100vh;
            background-color: #1e2d40;
            width: 240px;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 100;
            padding-top: 1rem;
        }

        .sidebar .brand {
            color: #fff;
            font-size: 1.2rem;
            font-weight: 700;
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #2e4057;
            margin-bottom: 0.5rem;
        }

        .sidebar .nav-link {
            color: #adb5bd;
            padding: 0.65rem 1.5rem;
            border-radius: 0;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.9rem;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            color: #fff;
            background-color: #2e4057;
        }

        .sidebar .nav-link i {
            font-size: 1rem;
            width: 20px;
        }

        .sidebar .nav-section {
            color: #5a7a8a;
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            padding: 1rem 1.5rem 0.3rem;
        }

        .main-content {
            margin-left: 240px;
            padding: 0;
        }

        .topbar {
            background-color: #fff;
            border-bottom: 1px solid #dee2e6;
            padding: 0.75rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 99;
        }

        .topbar .page-title {
            font-size: 1rem;
            font-weight: 600;
            color: #1e2d40;
            margin: 0;
        }

        .topbar .user-info {
            font-size: 0.85rem;
            color: #6c757d;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .content-area {
            padding: 1.5rem;
        }

        .card {
            border: none;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.07);
            border-radius: 10px;
        }

        .card-header {
            background-color: #fff;
            border-bottom: 1px solid #f0f0f0;
            font-weight: 600;
            padding: 1rem 1.25rem;
            border-radius: 10px 10px 0 0 !important;
        }

        .btn-primary {
            background-color: #1e6fdb;
            border-color: #1e6fdb;
        }

        .btn-primary:hover {
            background-color: #1558b0;
            border-color: #1558b0;
        }

        .table th {
            background-color: #f8f9fa;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .badge-active {
            background-color: #d1fae5;
            color: #065f46;
        }

        .stat-card {
            border-radius: 10px;
            border: none;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
        }
    </style>
</head>

<body>

    <!-- ===== SIDEBAR ===== -->
    <div class="sidebar">
        <div class="brand">
            Kasir Sumber Rejeki
        </div>

        <?php if ($_SESSION['user_role'] == 'admin'): ?>
            <div class="nav-section">Menu Utama</div>
            <!-- Gunakan $base_url -->
            <a href="<?= $base_url ?>admin/index.php"
                class="nav-link <?= (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : '' ?>">
                Dashboard
            </a>

            <div class="nav-section">Master Data</div>
            <a href="<?= $base_url ?>admin/kategori/index.php"
                class="nav-link <?= (strpos($_SERVER['PHP_SELF'], 'kategori') !== false) ? 'active' : '' ?>">
                Kategori
            </a>
            <a href="<?= $base_url ?>admin/item/index.php"
                class="nav-link <?= (strpos($_SERVER['PHP_SELF'], 'item') !== false) ? 'active' : '' ?>">
                Item / Produk
            </a>
        <?php endif; ?>

        <?php if ($_SESSION['user_role'] == 'user'): ?>
            <div class="nav-section">Transaksi</div>
            <a href="<?= $base_url ?>kasir/index.php"
                class="nav-link <?= (strpos($_SERVER['PHP_SELF'], 'transaksi') !== false) ? 'active' : '' ?>">
                Kasir
            </a>
        <?php endif; ?>

        <div class="nav-section">Riwayat</div>
        <?php if ($_SESSION['user_role'] == 'admin'): ?>
            <a href="<?= $base_url ?>kasir/history.php"
                class="nav-link <?= (strpos($_SERVER['PHP_SELF'], 'history') !== false) ? 'active' : '' ?>">
                History Admin
            </a>
        <?php else: ?>
            <a href="<?= $base_url ?>kasir/history.php"
                class="nav-link <?= (strpos($_SERVER['PHP_SELF'], 'history') !== false) ? 'active' : '' ?>">
                History
            </a>
        <?php endif; ?>

        <div style="position: absolute; bottom: 1rem; width: 100%;">
            <a href="<?= $base_url ?>logout.php" class="nav-link text-danger w-10 p-1 m-1 border rounded"
                onclick="return confirm('Yakin keluar?')">
                <i class="bi bi-box-arrow-left"></i> Logout
            </a>
        </div>
    </div>


    <!-- ===== MAIN CONTENT ===== -->
    <div class="main-content">

        <!-- Topbar -->
        <div class="topbar">
            <h6 class="page-title"><?= $title ?? 'Dashboard' ?></h6>
            <div class="user-info">
                <i class="bi bi-person-circle" style="font-size:1.1rem"></i>
                <?= $_SESSION['user_name'] ?>
            </div>
        </div>

        <!-- Content area mulai di sini -->
        <div class="content-area">