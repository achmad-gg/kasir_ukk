<?php
require '../../koneksi.php';

// 1. Cek ID di awal sebelum ada HTML apapun
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

// 2. Ambil data item & kategori
$item_query = $conn->query("SELECT * FROM items WHERE id = '$id'");
if ($item_query->num_rows == 0) {
    header("Location: index.php");
    exit;
}
$item = $item_query->fetch_assoc();
$categories = $conn->query("SELECT * FROM categories");

$error = '';

// 3. Proses Update (Dijalankan sebelum include header)
if (isset($_POST['update'])) {
    $category_id = $_POST['category_id'];
    $name = mysqli_real_escape_string($conn, trim($_POST['item_name']));
    $price = trim($_POST['price']);
    $stock = trim($_POST['stock']);

    $update = $conn->query("UPDATE items SET
        category_id = '$category_id',
        name = '$name',
        price = '$price',
        stock = '$stock' 
        WHERE id = '$id'");

    if ($update) {
        // Gunakan session untuk notif (pastikan session_start() ada di koneksi.php)
        $_SESSION['notif'] = ['type' => 'success', 'msg' => 'Item berhasil diperbarui!'];
        header("Location: index.php");
        exit;
    } else {
        $error = "Gagal mengupdate data: " . $conn->error;
    }
}

// 4. Baru masukkan header HTML setelah logika PHP selesai
include '../../includes/header.php';
?>

<div class="col-lg-6">
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Edit Item</h5>
        </div>
        <div class="card-body">
            <?php if ($error): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="category_id" class="form-select" required>
                        <?php while ($cat = $categories->fetch_assoc()): ?>
                            <option value="<?= $cat['id'] ?>" <?= ($cat['id'] == $item['category_id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['name']) ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Item</label>
                    <input type="text" name="item_name" class="form-control" value="<?= htmlspecialchars($item['name']) ?>" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Harga</label>
                        <input type="number" name="price" class="form-control" value="<?= $item['price'] ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" name="stock" class="form-control" value="<?= $item['stock'] ?>" required>
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" name="update" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="index.php" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
