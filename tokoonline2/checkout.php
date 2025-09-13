<?php
$page_title = "Checkout";
require_once 'header.php';

// Wajib login untuk checkout
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    // Simpan URL checkout untuk redirect setelah login
    $_SESSION['redirect_url'] = 'checkout.php';
    header("location: login.php");
    exit;
}

// Ambil item dari session keranjang
$cart_items = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];

// Jika keranjang kosong, redirect ke halaman utama
if (empty($cart_items)) {
    header("location: index.php");
    exit;
}

// Ambil data user yang sedang login
$user_id = $_SESSION['id'];
$sql = "SELECT nama, email, alamat, no_hp FROM users WHERE id = ?";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

$grand_total = 0;
foreach ($cart_items as $item) {
    $grand_total += $item['harga'] * $item['quantity'];
}

?>

<div class="container my-5">
    <h2 class="mb-4">Checkout</h2>
    <div class="row">
        <!-- Kolom Kiri: Alamat & Pembayaran -->
        <div class="col-md-7">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Alamat Pengiriman</h4>
                    <form action="order_action.php" method="POST">
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Penerima</label>
                            <input type="text" class="form-control" id="nama" name="nama" value="<?php echo htmlspecialchars($user['nama']); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="alamat" class="form-label">Alamat Lengkap</label>
                            <textarea class="form-control" id="alamat" name="alamat" rows="3" required><?php echo htmlspecialchars($user['alamat']); ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="no_hp" class="form-label">Nomor HP</label>
                            <input type="text" class="form-control" id="no_hp" name="no_hp" value="<?php echo htmlspecialchars($user['no_hp']); ?>" required>
                        </div>

                        <hr>

                        <h4 class="card-title mt-4">Metode Pembayaran</h4>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="metode_pembayaran" id="cod" value="COD" checked>
                                <label class="form-check-label" for="cod">
                                    Cash on Delivery (COD)
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="metode_pembayaran" id="transfer" value="Transfer">
                                <label class="form-check-label" for="transfer">
                                    Transfer Bank
                                </label>
                            </div>
                        </div>

                        <!-- Hidden fields untuk data order -->
                        <input type="hidden" name="user_id" value="<?php echo $user_id; ?>">
                        <input type="hidden" name="total_harga" value="<?php echo $grand_total; ?>">

                        <div class="d-grid mt-4">
                            <button type="submit" name="place_order" class="btn btn-success btn-lg">Pesan Sekarang</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Ringkasan Pesanan -->
        <div class="col-md-5">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Ringkasan Pesanan</h4>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($cart_items as $id => $item): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span><?php echo htmlspecialchars($item['nama']); ?> <small>(x<?php echo $item['quantity']; ?>)</small></span>
                            <span>Rp <?php echo number_format($item['harga'] * $item['quantity'], 0, ',', '.'); ?></span>
                        </li>
                        <?php endforeach; ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center fw-bold">
                            <span>Total</span>
                            <span>Rp <?php echo number_format($grand_total, 0, ',', '.'); ?></span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>
