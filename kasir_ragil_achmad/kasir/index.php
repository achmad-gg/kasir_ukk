<?php
$title = 'Kasir - Transaksi Baru';
require '../koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
} elseif ($_SESSION['user_role'] == 'admin') {
    $_SESSION['notif'] = ['type' => 'success', 'msg' => 'Admin tidak bisa melakukan transaksi!'];
    header("Location: ../admin/index.php");
    exit;
}

// Ambil semua item yang stoknya > 0
$items = mysqli_query(
    $conn,
    "SELECT i.*, c.name as kategori
     FROM items i
     JOIN categories c ON i.category_id = c.id
     WHERE i.stock > 0
     ORDER BY c.name, i.name"
);

// Hitung total keranjang saat ini
$keranjang = $_SESSION['keranjang'] ?? [];
$total = array_sum(array_column($keranjang, 'subtotal'));
$jml_item = count($keranjang);
require '../includes/header.php';
?>

<!-- <?php include '../includes/alert.php'; ?> -->

<div class="row g-3">

    <!-- Kiri: Daftar item -->
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-box-seam me-2"></i>Pilih Item</span>
                <span class="badge bg-secondary"><?= mysqli_num_rows($items) ?> item tersedia</span>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="ps-3">Nama Item</th>
                            <th>Kategori</th>
                            <th class="text-end">Harga</th>
                            <th class="text-center">Stok</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($items) == 0): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Tidak ada item tersedia</td>
                            </tr>
                        <?php else: ?>
                            <?php while ($row = mysqli_fetch_assoc($items)): ?>
                                <tr>
                                    <td class="ps-3 fw-semibold"><?= htmlspecialchars($row['name']) ?></td>
                                    <td><span class="badge bg-light text-dark"><?= htmlspecialchars($row['kategori']) ?></span>
                                    </td>
                                    <td class="text-end">Rp <?= number_format($row['price'], 0, ',', '.') ?></td>
                                    <td class="text-center"><?= $row['stock'] ?></td>
                                    <td class="text-center">
                                        <!-- Form tambah ke keranjang -->
                                        <form method="POST" action="keranjang.php"
                                            class="d-inline-flex align-items-center gap-1">
                                            <input type="hidden" name="aksi" value="tambah">
                                            <input type="hidden" name="item_id" value="<?= $row['id'] ?>">
                                            <input type="number" name="qty" value="1" min="1" max="<?= $row['stock'] ?>"
                                                class="form-control form-control-sm" style="width:60px">
                                            <button type="submit" class="btn btn-primary btn-sm">
                                                <i class="bi bi-cart-plus">tambah</i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Kanan: Ringkasan keranjang -->
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-cart3 me-2"></i>Keranjang</span>
                <span class="badge bg-primary"><?= $jml_item ?> item</span>
            </div>
            <div class="card-body p-0">
                <?php if (empty($keranjang)): ?>
                    <div class="text-center text-muted py-5">
                        <i class="bi bi-cart-x" style="font-size:2rem"></i>
                        <p class="mt-2 mb-0">Keranjang masih kosong</p>
                        <small>Pilih item dari tabel di sebelah kiri</small>
                    </div>
                <?php else: ?>
                    <table class="table table-sm mb-0">
                        <thead>
                            <tr>
                                <th class="ps-3">Item</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Subtotal</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($keranjang as $idx => $item): ?>
                                <tr>
                                    <td class="ps-3">
                                        <div style="font-size:0.85rem;font-weight:600"><?= htmlspecialchars($item['nama']) ?>
                                        </div>
                                        <div style="font-size:0.75rem;color:#6c757d">
                                            Rp <?= number_format($item['harga'], 0, ',', '.') ?> / pcs
                                        </div>
                                    </td>
                                    <td class="text-center"><?= $item['qty'] ?></td>
                                    <td class="text-end fw-semibold">
                                        Rp <?= number_format($item['subtotal'], 0, ',', '.') ?>
                                    </td>
                                    <td class="text-center">
                                        <a href="keranjang.php?hapus=<?= $idx ?>" class="btn btn-outline-danger btn-sm"
                                            onclick="return confirm('Hapus item ini dari keranjang?')">
                                            <i class="bi bi-trash"></i>
                                            hapus
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <!-- Total & tombol bayar -->
                    <div class="p-3 border-top">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="fw-semibold">Total Belanja:</span>
                            <span class="fw-bold fs-5" style="color:#1e6fdb">
                                Rp <?= number_format($total, 0, ',', '.') ?>
                            </span>
                        </div>
                        <div class="d-grid gap-2">
                            <a href="bayar.php" class="btn btn-success">
                                <i class="bi bi-cash-coin me-1"></i> Proses Pembayaran
                            </a>
                            <a href="keranjang.php?kosongkan=1" class="btn btn-outline-danger btn-sm"
                                onclick="return confirm('Kosongkan seluruh keranjang?')">
                                <i class="bi bi-trash me-1"></i> Kosongkan Keranjang
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

</div>

<?php require '../includes/footer.php'; ?>