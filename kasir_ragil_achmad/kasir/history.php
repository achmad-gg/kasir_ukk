<?php
$title = 'History Transaksi';
require '../koneksi.php';

// Ambil semua transaksi terbaru + nama kasir
$transaksi = mysqli_query(
    $conn,
    "SELECT t.*, u.name as kasir,
            COUNT(td.id) as jml_item
     FROM transactions t
     JOIN users u ON t.user_id = u.id
     LEFT JOIN transaction_details td ON t.id = td.transaction_id
     GROUP BY t.id
     ORDER BY t.date DESC"
);
require '../includes/header.php';
?>

<!-- <?php include '../includes/alert.php'; ?> -->

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-clock-history me-2"></i>Riwayat Transaksi</span>
        <?php if ($_SESSION['user_role'] == 'user'): ?>
            <a href="index.php" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-circle me-1"></i> Transaksi Baru
            </a>
        <?php endif; ?>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th class="ps-3">No. Transaksi</th>
                    <th>Tanggal & Waktu</th>
                    <th>Kasir</th>
                    <th class="text-center">Jml Item</th>
                    <th class="text-end">Total</th>
                    <th class="text-end">Dibayar</th>
                    <th class="text-end">Kembalian</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($transaksi) == 0): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-5">Belum ada transaksi</td>
                    </tr>
                <?php else: ?>
                    <?php while ($row = mysqli_fetch_assoc($transaksi)): ?>
                        <tr>
                            <td class="ps-3">
                                <span class="badge bg-light text-dark fw-semibold">
                                    #<?= str_pad($row['id'], 4, '0', STR_PAD_LEFT) ?>
                                </span>
                            </td>
                            <td style="font-size:0.85rem">
                                <?= date('d M Y', strtotime($row['date'])) ?>
                                <span class="text-muted"><?= date('H:i', strtotime($row['date'])) ?></span>
                            </td>
                            <td><?= htmlspecialchars($row['kasir']) ?></td>
                            <td class="text-center">
                                <span class="badge bg-secondary"><?= $row['jml_item'] ?> item</span>
                            </td>
                            <td class="text-end fw-semibold">
                                Rp <?= number_format($row['total'], 0, ',', '.') ?>
                            </td>
                            <td class="text-end">
                                Rp <?= number_format($row['pay_total'], 0, ',', '.') ?>
                            </td>
                            <td class="text-end" style="color:#16a34a;font-weight:600">
                                Rp <?= number_format($row['pay_total'] - $row['total'], 0, ',', '.') ?>
                            </td>
                            <td class="text-center">
                                <a href="struk.php?id=<?= $row['id'] ?>" class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-receipt me-1"></i>Struk
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require '../includes/footer.php'; ?>