<?php
// keranjang.php — hanya proses, tidak ada tampilan
// Semua aksi redirect kembali ke index.php

require '../koneksi.php';

// Pastikan user sudah login
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

// ─── TAMBAH ITEM KE KERANJANG ───────────────────────────────
if (isset($_POST['aksi']) && $_POST['aksi'] == 'tambah') {

    $item_id = (int) $_POST['item_id'];
    $qty     = (int) $_POST['qty'];

    // Validasi qty
    if ($qty < 1) $qty = 1;

    // Ambil data item dari database — pakai prepared statement
    $stmt = mysqli_prepare($conn, "SELECT * FROM items WHERE id = ? AND stock > 0");
    mysqli_stmt_bind_param($stmt, "i", $item_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $item   = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if (!$item) {
        $_SESSION['notif'] = ['type' => 'danger', 'msg' => 'Item tidak ditemukan atau stok habis!'];
        header('Location: index.php');
        exit;
    }

    // Pastikan qty tidak melebihi stok
    if ($qty > $item['stock']) {
        $qty = $item['stock'];
    }

    // Cek apakah item sudah ada di keranjang
    $sudah_ada = false;
    if (isset($_SESSION['keranjang'])) {
        foreach ($_SESSION['keranjang'] as $idx => $baris) {
            if ($baris['item_id'] == $item_id) {
                // Tambahkan qty — tapi jangan melebihi stok
                $qty_baru = $baris['qty'] + $qty;
                if ($qty_baru > $item['stock']) {
                    $qty_baru = $item['stock'];
                }
                $_SESSION['keranjang'][$idx]['qty']      = $qty_baru;
                $_SESSION['keranjang'][$idx]['subtotal'] = $item['price'] * $qty_baru;
                $sudah_ada = true;
                break;
            }
        }
    }

    // Kalau belum ada, tambahkan sebagai item baru
    if (!$sudah_ada) {
        $_SESSION['keranjang'][] = [
            'item_id'  => $item['id'],
            'nama'     => $item['name'],
            'harga'    => $item['price'],
            'qty'      => $qty,
            'subtotal' => $item['price'] * $qty
        ];
    }

    $_SESSION['notif'] = ['type' => 'success', 'msg' => $item['name'] . ' berhasil ditambahkan ke keranjang!'];
    header('Location: index.php');
    exit;
}

// ─── HAPUS SATU ITEM DARI KERANJANG ─────────────────────────
if (isset($_GET['hapus'])) {
    $idx = (int) $_GET['hapus'];
    if (isset($_SESSION['keranjang'][$idx])) {
        $nama = $_SESSION['keranjang'][$idx]['nama'];
        unset($_SESSION['keranjang'][$idx]);
        // Re-index array agar tidak ada gap
        $_SESSION['keranjang'] = array_values($_SESSION['keranjang']);
        $_SESSION['notif'] = ['type' => 'warning', 'msg' => $nama . ' dihapus dari keranjang.'];
    }
    header('Location: index.php');
    exit;
}

// ─── KOSONGKAN SELURUH KERANJANG ────────────────────────────
if (isset($_GET['kosongkan'])) {
    unset($_SESSION['keranjang']);
    $_SESSION['notif'] = ['type' => 'warning', 'msg' => 'Keranjang berhasil dikosongkan.'];
    header('Location: index.php');
    exit;
}

// Kalau tidak ada aksi yang cocok, balik ke index
header('Location: index.php');
exit;
