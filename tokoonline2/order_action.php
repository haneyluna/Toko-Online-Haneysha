<?php
require_once 'config.php';

// Pastikan user sudah login
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}

// Pastikan form telah disubmit
if (isset($_POST['place_order'])) {

    // Ambil data dari form dan session
    $user_id = $_POST['user_id'];
    $total_harga = $_POST['total_harga'];
    $cart_items = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];

    // Validasi dasar
    if (empty($user_id) || empty($total_harga) || empty($cart_items)) {
        // Redirect kembali jika ada data yang kurang
        header("location: checkout.php");
        exit;
    }

    // Mulai transaksi database
    $mysqli->begin_transaction();

    try {
        // 1. Insert ke tabel `orders`
        $sql_order = "INSERT INTO orders (user_id, total_harga, status) VALUES (?, ?, 'menunggu')";
        $stmt_order = $mysqli->prepare($sql_order);
        $stmt_order->bind_param("id", $user_id, $total_harga);
        $stmt_order->execute();

        // Dapatkan ID dari order yang baru saja dibuat
        $order_id = $stmt_order->insert_id;

        // 2. Insert ke tabel `order_details`
        $sql_details = "INSERT INTO order_details (order_id, product_id, jumlah, harga) VALUES (?, ?, ?, ?)";
        $stmt_details = $mysqli->prepare($sql_details);

        foreach ($cart_items as $product_id => $item) {
            $jumlah = $item['quantity'];
            $harga = $item['harga'];
            $stmt_details->bind_param("iiid", $order_id, $product_id, $jumlah, $harga);
            $stmt_details->execute();
        }

        // Jika semua query berhasil, commit transaksi
        $mysqli->commit();

        // 3. Kosongkan keranjang belanja
        unset($_SESSION['cart']);

        // 4. Redirect ke halaman sukses
        $_SESSION['latest_order_id'] = $order_id;
        header("location: order_success.php");
        exit;

    } catch (mysqli_sql_exception $exception) {
        // Jika terjadi error, rollback transaksi
        $mysqli->rollback();
        
        // Tampilkan pesan error atau redirect ke halaman error
        // Untuk sekarang, kita redirect kembali ke checkout
        // Anda bisa menambahkan logging error di sini
        header("location: checkout.php?error=1");
        exit;
    }

} else {
    // Jika file diakses langsung, redirect ke halaman utama
    header("location: index.php");
    exit;
}
?>
