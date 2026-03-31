<?php
$title = 'Proses Pembayaran';
require '../koneksi.php';

// jika keranjang kosong, balik ke kasir
$keranjang = $_SESSION['keranjang'] ?? [];
if (empty($keranjang)) {
    $_SESSION['notif'] = ['type' => 'warning', 'msg' => 'Keranjang masih kosong!'];
    header('Location: index.php');
    exit;
}

$total = array_sum(array_column($keranjang, 'subtotal'));
$error = '';


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $bayar = (int) str_replace('.', '', $_POST['bayar']); // hapus titik pemisah ribuan

    if ($bayar < $total) {
        $error = 'Uang pembayaran kurang! Minimal Rp ' . number_format($total, 0, ',', '.');
    } else {

        // 1. Simpan ke tabel transactions
        $user_id = $_SESSION['user_id'];
        $stmt = mysqli_prepare($conn,
            "INSERT INTO transactions (user_id, date, total, pay_total)
             VALUES (?, NOW(), ?, ?)");
        mysqli_stmt_bind_param($stmt, "iii", $user_id, $total, $bayar);
        mysqli_stmt_execute($stmt);
        $trx_id = mysqli_insert_id($conn);
        mysqli_stmt_close($stmt);

        // 2. Simpan detail tiap item & kurangi stok
        foreach ($keranjang as $item) {
            // Insert transaction_details
            $stmt2 = mysqli_prepare($conn,
                "INSERT INTO transaction_details (transaction_id, item_id, qty, subtotal)
                 VALUES (?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt2, "iiii",
                $trx_id, $item['item_id'], $item['qty'], $item['subtotal']);
            mysqli_stmt_execute($stmt2);
            mysqli_stmt_close($stmt2);

            // Kurangi stok item
            $stmt3 = mysqli_prepare($conn,
                "UPDATE items SET stock = stock - ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt3, "ii", $item['qty'], $item['item_id']);
            mysqli_stmt_execute($stmt3);
            mysqli_stmt_close($stmt3);
        }

        // 3. Kosongkan keranjang
        unset($_SESSION['keranjang']);

        // 4. Redirect ke struk
        header('Location: struk.php?id=' . $trx_id);
        exit;
    }
}

include '../includes/header.php';
?>

<!-- <?php include '../includes/alert.php'; ?> -->

<div class="row justify-content-center">
    <div class="col-lg-6">

        <!-- Ringkasan belanja -->
        <div class="card mb-3">
            <div class="card-header">
                <i class="bi bi-receipt me-2"></i>Ringkasan Belanja
            </div>
            <div class="card-body p-0">
                <table class="table table-sm mb-0">
                    <thead>
                        <tr>
                            <th class="ps-3">Item</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Harga</th>
                            <th class="text-end pe-3">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($keranjang as $item): ?>
                        <tr>
                            <td class="ps-3"><?= htmlspecialchars($item['nama']) ?></td>
                            <td class="text-center"><?= $item['qty'] ?></td>
                            <td class="text-end">Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                            <td class="text-end pe-3">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr class="table-light">
                            <td colspan="3" class="ps-3 fw-bold">TOTAL</td>
                            <td class="text-end pe-3 fw-bold" style="color:#1e6fdb;font-size:1.05rem">
                                Rp <?= number_format($total, 0, ',', '.') ?>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Form pembayaran -->
        <div class="card">
            <div class="card-header">
                <i class="bi bi-cash-coin me-2"></i>Input Pembayaran
            </div>
            <div class="card-body">

                <?php if ($error): ?>
                <div class="alert alert-danger d-flex align-items-center gap-2 py-2 mb-3">
                    <i class="bi bi-exclamation-circle-fill"></i> <?= $error ?>
                </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Total Tagihan
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="text" class="form-control fw-bold"
                                   value="<?= number_format($total, 0, ',', '.') ?>"
                                   readonly style="background:#f8f9fa;font-size:1.1rem">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            Uang Bayar <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="number" name="bayar" id="bayar"
                                   class="form-control"
                                   min="<?= $total ?>"
                                   placeholder="Masukkan nominal uang"
                                   oninput="hitungKembalian()"
                                   required autofocus>
                        </div>
                    </div>

                    <!-- Preview kembalian -->
                    <div class="mb-3 p-3 rounded" id="preview-kembalian"
                         style="background:#f0fdf4;border:1px solid #86efac;display:none">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-semibold text-success">Kembalian:</span>
                            <span class="fw-bold fs-5 text-success" id="nominal-kembalian">Rp 0</span>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="bi bi-check-circle me-1"></i> Bayar & Cetak Struk
                        </button>
                        <a href="index.php" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Kembali ke Kasir
                        </a>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

<script>
const total = <?= $total ?>;

function hitungKembalian() {
    const bayar     = parseInt(document.getElementById('bayar').value) || 0;
    const kembalian = bayar - total;
    const preview   = document.getElementById('preview-kembalian');
    const nominal   = document.getElementById('nominal-kembalian');

    if (bayar >= total) {
        nominal.textContent = 'Rp ' + kembalian.toLocaleString('id-ID');
        preview.style.display = 'block';
        preview.style.background = '#f0fdf4';
        preview.style.borderColor = '#86efac';
        nominal.style.color = '#16a34a';
    } else if (bayar > 0) {
        const kurang = total - bayar;
        nominal.textContent = 'Kurang Rp ' + kurang.toLocaleString('id-ID');
        preview.style.display = 'block';
        preview.style.background = '#fef2f2';
        preview.style.borderColor = '#fca5a5';
        nominal.style.color = '#dc2626';
    } else {
        preview.style.display = 'none';
    }
}
</script>

<!-- <?php require '../includes/footer.php'; ?> -->
