<?php
// Cara pakai:
// Sebelum redirect: $_SESSION['notif'] = ['type'=>'success', 'msg'=>'Data berhasil disimpan!'];
// Di halaman tujuan: include '../includes/alert.php';

if (isset($_SESSION['notif'])):
    $type = $_SESSION['notif']['type']; // success | danger | warning | info
    $msg  = $_SESSION['notif']['msg'];
    unset($_SESSION['notif']);
?>
<div class="alert alert-<?= $type ?> alert-dismissible alert-auto d-flex align-items-center gap-2 mb-3" role="alert">
    <?php if ($type == 'success'): ?>
        <i class="bi bi-check-circle-fill"></i>
    <?php elseif ($type == 'danger'): ?>
        <i class="bi bi-x-circle-fill"></i>
    <?php else: ?>
        <i class="bi bi-info-circle-fill"></i>
    <?php endif; ?>
    <span><?= $msg ?></span>
    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>
