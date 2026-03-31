<?php
require '../../koneksi.php';

// 1. Cek ID
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET["id"];

// 2. Ambil data lama untuk ditampilkan di input
$data = $conn->query("SELECT * FROM categories WHERE id = '$id'")->fetch_assoc();

if (!$data) {
    header("Location: index.php");
    exit;
}


if (isset($_POST['update'])) {
    $name = trim($_POST['name']);
    
    $update = $conn->query("UPDATE categories SET name = '$name' WHERE id = '$id'");
    
    if ($update) {
        session_start(); // Pastikan session sudah start jika ingin pakai notif
        $_SESSION['notif'] = ['type' => 'success', 'msg' => 'Kategori berhasil diupdate!'];
        header("Location: index.php");
        exit;
    }
}

include '../../includes/header.php';
?>

<div class="col-lg-5">
    <div class="card">
        <div class="card-header"><span>Ubah Kategori</span></div>
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Nama Baru</label>
                    <input type="text" name="name" value="<?= htmlspecialchars($data['name']) ?>" class="form-control" required>
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" name="update" class="btn btn-primary">Update</button>
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../../includes/footer.php'; ?>
