<?php
$title = 'Tambah Kategori';
require '../../koneksi.php';
include '../../includes/header.php';

if (!isset($_SESSION['user_id']) && $_SESSION['user_role'] !== 'admin') {
    header('Location: ../../auth/login.php');
} elseif ($_SESSION['user_role'] !== 'admin') {
    header('Location: ../../kasir/index.php');
}

$error = '';

$data = $conn->query("SELECT * FROM categories ORDER BY id DESC");
?>

<?php include '../../includes/alert.php'; ?>

<div class="row g-3">

    <!-- Kiri: Tambah kategori -->
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Tambah Kategori</span>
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
                            <input type="text" name="name" id="" class="form-control"
                                placeholder=" Masukkan kategori baru" required autofocus>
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
                <span><i class="bi bi-box-seam me-2"></i>Daftar Kategori</span>
                <span class="badge bg-secondary"><?= mysqli_num_rows($data) ?> kategori tersedia</span>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="ps-3">Nama kategori</th>
                            <th class="text-start">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($data) == 0): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">Tidak ada kategori tersedia</td>
                            </tr>
                        <?php else: ?>
                            <?php while ($row = mysqli_fetch_assoc($data)): ?>
                                <tr>
                                    <td class="ps-3 fw-semibold"><?= htmlspecialchars($row['name']) ?></td>
                                    <td>
                                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-outline-primary btn-sm">edit</a>
                                        <a href="hapus.php?id=<?= $row['id'] ?>"
                                            onclick="return confirm('Yakin hapus kategori <?= $row['name'] ?>?')"
                                            class="btn btn-outline-danger btn-sm"">hapus</a>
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
<?php include '../../includes/footer.php';