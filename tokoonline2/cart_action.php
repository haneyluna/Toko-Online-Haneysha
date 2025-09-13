<?php
require_once 'config.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Inisialisasi keranjang jika belum ada
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

switch ($action) {
    case 'add':
        if ($id > 0) {
            // Cek apakah produk sudah ada di keranjang
            if (isset($_SESSION['cart'][$id])) {
                // Jika sudah ada, tambah jumlahnya
                $_SESSION['cart'][$id]['quantity']++;
            } else {
                // Jika belum ada, ambil dari db dan tambahkan ke keranjang
                $sql = "SELECT nama, harga, gambar FROM products WHERE id = ?";
                if ($stmt = $mysqli->prepare($sql)) {
                    $stmt->bind_param("i", $id);
                    if ($stmt->execute()) {
                        $result = $stmt->get_result();
                        if ($product = $result->fetch_assoc()) {
                            $_SESSION['cart'][$id] = [
                                'nama' => $product['nama'],
                                'harga' => $product['harga'],
                                'gambar' => $product['gambar'],
                                'quantity' => 1
                            ];
                        }
                    }
                    $stmt->close();
                }
            }
        }
        // Redirect ke halaman keranjang
        header('location: cart.php');
        exit;

    case 'remove':
        if ($id > 0 && isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
        }
        header('location: cart.php');
        exit;

    case 'update':
        if (isset($_POST['update_cart'])) {
            foreach ($_POST['quantities'] as $id => $quantity) {
                $id = (int)$id;
                $quantity = (int)$quantity;
                if ($quantity > 0 && isset($_SESSION['cart'][$id])) {
                    $_SESSION['cart'][$id]['quantity'] = $quantity;
                } else {
                    // Jika kuantitas 0 atau kurang, hapus item
                    unset($_SESSION['cart'][$id]);
                }
            }
        }
        header('location: cart.php');
        exit;

    case 'clear':
        $_SESSION['cart'] = [];
        header('location: cart.php');
        exit;

    default:
        // Jika tidak ada aksi, kembali ke halaman utama
        header('location: index.php');
        exit;
}
?>