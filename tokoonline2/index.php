<?php
$page_title = "Selamat Datang di Toko Kue Online";
require_once 'header.php';

// Ambil semua produk dari database
$sql = "SELECT * FROM products ORDER BY id DESC";
$result = $mysqli->query($sql);
?>

<!-- Banner -->
<header class="bg-light p-5 rounded-lg mb-4 text-center">
    <h1 class="display-4">Selamat Datang di Toko Kue Kami!</h1>
    <p class="lead">Temukan kue favorit Anda dengan kualitas terbaik.</p>
    <a class="btn btn-primary btn-lg" href="#produk" role="button">Belanja Sekarang</a>
</header>

<!-- Daftar Produk -->
<main id="produk">
    <h2 class="text-center my-4">Produk Kami</h2>
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
        <?php
        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
        ?>
        <div class="col">
            <div class="card h-100 shadow-sm product-card">
                <img src="assets/img/<?php echo htmlspecialchars($row['gambar']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($row['nama']); ?>">
                <div class="card-body">
                    <h5 class="card-title"><?php echo htmlspecialchars($row['nama']); ?></h5>
                    <p class="card-text">Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></p>
                </div>
                <div class="card-footer bg-transparent border-top-0">
                    <a href="cart_action.php?action=add&id=<?php echo $row['id']; ?>" class="btn btn-success w-100">
                        <i class="fas fa-cart-plus"></i> Tambah ke Keranjang
                    </a>
                </div>
            </div>
        </div>
        <?php
            }
        } else {
            echo "<p class='col-12 text-center'>Belum ada produk yang ditambahkan.</p>";
        }
        ?>
    </div>
</main>

<?php require_once 'footer.php'; ?>
