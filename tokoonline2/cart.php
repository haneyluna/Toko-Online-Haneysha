<?php
$page_title = "Keranjang Belanja";
require_once 'header.php';

// Ambil item dari session
$cart_items = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
$grand_total = 0;
?>

<h2 class="mb-4">Keranjang Belanja Anda</h2>
<?php if (!empty($cart_items)): ?>
    <form action="cart_action.php?action=update" method="post">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th scope="col" style="width: 10%;">Gambar</th>
                        <th scope="col" style="width: 35%;">Produk</th>
                        <th scope="col" style="width: 15%;">Harga</th>
                        <th scope="col" style="width: 15%;">Jumlah</th>
                        <th scope="col" style="width: 15%;">Subtotal</th>
                        <th scope="col" style="width: 10%;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart_items as $id => $item): 
                        $subtotal = $item['harga'] * $item['quantity'];
                        $grand_total += $subtotal;
                    ?>
                    <tr>
                        <td><img src="assets/img/<?php echo htmlspecialchars($item['gambar']); ?>" width="80" alt="<?php echo htmlspecialchars($item['nama']); ?>"></td>
                        <td><?php echo htmlspecialchars($item['nama']); ?></td>
                        <td>Rp <?php echo number_format($item['harga'], 0, ',', '.'); ?></td>
                        <td>
                            <input type="number" name="quantities[<?php echo $id; ?>]" class="form-control" value="<?php echo $item['quantity']; ?>" min="1">
                        </td>
                        <td>Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></td>
                        <td>
                            <a href="cart_action.php?action=remove&id=<?php echo $id; ?>" class="btn btn-danger btn-sm" title="Hapus item">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-4 flex-wrap">
            <div>
                <button type="submit" name="update_cart" class="btn btn-primary me-2 mb-2">Perbarui Keranjang</button>
                <a href="cart_action.php?action=clear" class="btn btn-warning mb-2">Kosongkan Keranjang</a>
            </div>
            <div class="text-end">
                <h4>Total Belanja: Rp <?php echo number_format($grand_total, 0, ',', '.'); ?></h4>
                <a href="checkout.php" class="btn btn-success btn-lg mt-2">Lanjutkan ke Checkout</a>
            </div>
        </div>
    </form>
<?php else: ?>
    <div class="alert alert-info text-center">
        <p class="mb-0">Keranjang belanja Anda masih kosong.</p>
        <a href="index.php#produk" class="btn btn-primary mt-3">Mulai Belanja</a>
    </div>
<?php endif; ?>

<?php require_once 'footer.php'; ?>
