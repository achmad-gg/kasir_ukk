<?php
$title = 'Struk Pembayaran';
require '../koneksi.php';

$id = (int) ($_GET['id'] ?? 0);
if (!$id) {
    header('Location: index.php');
    exit;
}

// Ambil data transaksi
$stmt = mysqli_prepare(
    $conn,
    "SELECT t.*, u.name as kasir
     FROM transactions t
     JOIN users u ON t.user_id = u.id
     WHERE t.id = ?"
);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$trx = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$trx) {
    header('Location: index.php');
    exit;
}

// Ambil detail item transaksi
$detail = mysqli_query(
    $conn,
    "SELECT td.*, i.name as nama_item, i.price
     FROM transaction_details td
     JOIN items i ON td.item_id = i.id
     WHERE td.transaction_id = $id"
);

$kembalian = $trx['pay_total'] - $trx['total'];
require '../includes/header.php';
?>

<!-- <?php include '../includes/alert.php'; ?> -->

<div class="row justify-content-center">
    <!-- Area Struk Minimalis -->
    <div class="col-lg-4 p-4 bg-white shadow-sm" id="struk-area"
        style="max-width: 400px; font-family: 'Times     new rowman';">

        <div class="text-center mb-3">
            <h4 class="mb-0 fw-bold">TOKO SUMBER REJEKI</h4>
            <small class="text-muted">Jl. Raya No. 123, Kota</small><br>
            <small><?= date('d/m/Y H:i', strtotime($trx['date'])) ?></small>
        </div>

        <div style="border-top: 1px dashed #000; padding: 10px 0;">
            <div class="d-flex justify-content-between small">
                <span>No: #<?= str_pad($trx['id'], 4, '0', STR_PAD_LEFT) ?></span>
                <span>Kasir: <?= htmlspecialchars($trx['kasir']) ?></span>
            </div>
        </div>

        <div style="border-top: 1px dashed #000; padding: 10px 0;">
            <?php while ($row = mysqli_fetch_assoc($detail)): ?>
                <div class="small mb-1">
                    <div class="d-flex justify-content-between">
                        <span><?= htmlspecialchars($row['nama_item']) ?></span>
                        <span><?= number_format($row['subtotal'], 0, ',', '.') ?></span>
                    </div>
                    <div class="text-muted" style="font-size: 0.75rem;">
                        <?= $row['qty'] ?> x <?= number_format($row['price'], 0, ',', '.') ?>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>

        <div style="border-top: 1px dashed #000; padding-top: 10px;">
            <div class="d-flex justify-content-between">
                <span>TOTAL</span>
                <span class="fw-bold">Rp <?= number_format($trx['total'], 0, ',', '.') ?></span>
            </div>
            <div class="d-flex justify-content-between small">
                <span>TUNAI</span>
                <span>Rp <?= number_format($trx['pay_total'], 0, ',', '.') ?></span>
            </div>
            <div class="d-flex justify-content-between fw-bold">
                <span>KEMBALI</span>
                <span>Rp <?= number_format($kembalian, 0, ',', '.') ?></span>
            </div>
        </div>

        <div class="text-center mt-4 small">
            <p>*** TERIMA KASIH ***</p>
        </div>
    </div>

    
    <div class="col-12 text-center mt-4 d-print-none">
        <button onclick="window.print()" class="btn btn-dark btn-sm px-4">
            <i class="bi bi-printer me-1"></i> Cetak
        </button>
        <a href="index.php" class="btn btn-outline-dark btn-sm px-4">
            Kembali
        </a>
    </div>
</div>

<style>
    @media print {
        body {
            background: none !important;
        }

        .sidebar,
        .topbar,
        .d-print-none {
            display: none !important;
        }

        #struk-area {
            box-shadow: none !important;
            margin: 0 auto;
            width: 100% !important;
        }
    }
</style>


<!-- <?php require '../includes/footer.php'; ?> -->