<?php
$title = 'Dashboard Admin';
require '../koneksi.php';
include '../includes/header.php';

if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit; 
}

$totalItem = $conn->query("SELECT COUNT(*) as total FROM items")->fetch_assoc()['total'];
$totalTrans = $conn->query("SELECT COUNT(*) as total FROM transactions")->fetch_assoc()['total'];
$totalCategory = $conn->query("SELECT COUNT(*) as total FROM categories")->fetch_assoc()['total'];
$totalOmzet = $conn->query("SELECT SUM(total) as total FROM transactions")->fetch_assoc()['total'];

$riwayatTrans = $conn->query(
    "SELECT t.*, u.name as kasir,
            COUNT(td.id) as jml_item
     FROM transactions t
     JOIN users u ON t.user_id = u.id
     LEFT JOIN transaction_details td ON t.id = td.transaction_id
     GROUP BY t.id
     ORDER BY t.date DESC"
);
?>

<!-- <?php include '../includes/alert.php'; ?> -->

<div class="container-fluid py-4">
    <!-- Dashboard Cards -->
    <div class="row g-3 mb-4">
        <!-- Kategori -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted fw-normal mb-1">Total Kategori</h6>
                            <h3 class="mb-0 fw-bold"><?= $totalCategory ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Items -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted fw-normal mb-1">Total Item</h6>
                            <h3 class="mb-0 fw-bold"><?= $totalItem ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Transaksi -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted fw-normal mb-1">Transaksi</h6>
                            <h3 class="mb-0 fw-bold"><?= $totalTrans ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Pendapatan -->
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted fw-normal mb-1">Pendapatan</h6>
                            <h3 class="mb-0 fw-bold">Rp <?= number_format($totalOmzet ?? 0, 0, ',', '.') ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Riwayat -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-clock-history me-2"></i>Riwayat Transaksi Terakhir</h5>
                    <span class="badge bg-primary rounded-pill px-3">
                        Total: <?= mysqli_num_rows($riwayatTrans) ?>
                    </span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">No. Transaksi</th>
                                    <th>Tanggal</th>
                                    <th class="text-center">Total Belanja</th>
                                    <th class="text-center">Status Bayar</th>
                                    <th class="text-center">Kasir</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (mysqli_num_rows($riwayatTrans) == 0): ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-5">Belum ada data transaksi hari
                                            ini.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php while ($row = mysqli_fetch_assoc($riwayatTrans)): ?>
                                        <tr>
                                            <td class="ps-4 fw-bold text-primary">
                                                #<?= str_pad($row['id'], 5, '0', STR_PAD_LEFT) ?>
                                            </td>
                                            <td><?= date('d M Y, H:i', strtotime($row['date'])) ?></td>
                                            <td class="text-center fw-semibold">
                                                Rp <?= number_format($row['total'], 0, ',', '.') ?>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-success-soft text-success">Lunas</span>
                                            </td>
                                            <td class="text-center">
                                                <small class="text-muted"><?= $row['kasir'] ?? 'System' ?></small>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<?php include '../includes/footer.php'; ?>