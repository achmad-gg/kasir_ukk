<?php
$title = 'Tambah Item';
require '../../koneksi.php';
include '../../includes/header.php';

if (!isset($_SESSION['user_id']) && $_SESSION['user_role'] !== 'admin') {
    header('Location: ../../auth/login.php');
} elseif ($_SESSION['user_role'] !== 'admin') {
    header('Location: ../../kasir/index.php');
}



$error = '';

$data = $conn->query(
    "SELECT i.id, i.name as item_name, i.price, i.stock,
    c.name as category_name
    FROM items i
    JOIN categories c ON c.id = i.category_id
    ORDER BY i.id DESC"
);

$lowStockCount = $conn->query("SELECT COUNT(*) as total FROM items WHERE stock <= 10")->fetch_assoc()['total'];
?>

<?php include '../../includes/alert.php'; ?>
<?php if ($lowStockCount > 0): ?>
    <div class="alert alert-warning d-flex align-items-center mb-3">
        <div>
            Ada <strong><?= $lowStockCount ?> item</strong> yang stoknya hampir habis. Segera lakukan stok ulang!
        </div>
    </div>
<?php endif; ?>

<div class="row g-3">

    <!-- Kiri: Tambah item -->
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Tambah Item</span>
            </div>
            <div class="card-body p-0">
                <?php if ($error): ?>
                    <div class="alert alert-danger d-flex align-items-center gap-2 py-2 mb-3">
                        <i class="bi bi-exclamation-circle-fill"></i> <?= $error ?>
                    </div>
                <?php endif; ?>
                <form method="POST" action="tambah.php">
                    <div class="mb-3">
                        <label class="form-label fw-semibold ps-3">
                            Nama <span class="text-danger">*</span>
                        </label>
                        <div class="input-group p-2">
                            <input type="text" name="name" id="" class="form-control" placeholder=" Masukkan item baru"
                                required autofocus>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold ps-3">
                            Kategori <span class="text-danger">*</span>
                        </label>
                        <div class="input-group p-2">
                            <select class="form-select" name="category_id" id="">
                                <?php $cat = $conn->query("SELECT * FROM categories");
                                while ($c = $cat->fetch_assoc()) {
                                    echo "<option value='$c[id]'>$c[name]</option>";
                                } ?>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold ps-3">
                            Harga
                        </label>
                        <div class="input-group p-2">
                            <span class="input-group-text">Rp</span>
                            <input type="text" name="price" class="form-control fw-bold"
                                style="background:#f8f9fa;font-size:1.1rem">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold ps-3">
                            Stock <span class="text-danger">*</span>
                        </label>
                        <div class="input-group p-2">
                            <input type="number" name="stock" id="" class="form-control" +" required autofocus>
                        </div>
                    </div>
                    <div class="d-grid gap-2 p-2">
                        <button type="submit" name="tambah" class="btn btn-success btn-">
                            <i class="bi bi-check-circle me-1"></i> Tambah
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Kanan: Daftar item -->
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-box-seam me-2"></i>Daftar item</span>
                <span class="badge bg-secondary"><?= mysqli_num_rows($data) ?> Item tersedia</span>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="ps-3">Nama Item</th>
                            <th class="text-center">Kategori</th>
                            <th class="text-center">Harga</th>
                            <th class="text-center">Stok</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($data) == 0): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Tidak ada item tersedia</td>
                            </tr>
                        <?php else: ?>
                            <?php while ($row = mysqli_fetch_assoc($data)): ?>
                                <?php
                                // Logika peringatan: stok di bawah 10 dianggap menipis
                                $isLow = $row['stock'] <= 10;
                                ?>
                                <tr class="<?= $isLow ? 'table-warning' : '' ?>">
                                    <td class="ps-3 fw-semibold">
                                        <?= htmlspecialchars($row['item_name']) ?>
                                        <?php if ($isLow): ?>
                                            <span class="badge bg-danger ms-1" style="font-size: 0.7rem;">Stok Tipis!</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center"><?= htmlspecialchars($row['category_name']) ?></td>
                                    <td class="text-center">Rp <?= number_format($row['price'], 0, ',', '.') ?></td>
                                    <td class="text-center">
                                        <span class="fw-bold <?= $isLow ? 'text-danger' : '' ?>">
                                            <?= $row['stock'] ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-outline-primary btn-sm">Edit</a>
                                        <a href="hapus.php?id=<?= $row['id'] ?>"
                                            onclick="return confirm('Yakin hapus item <?= $row['item_name'] ?>?')"
                                            class="btn btn-outline-danger btn-sm">Hapus</a>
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

<?php include '../../includes/footer.php'; ?>