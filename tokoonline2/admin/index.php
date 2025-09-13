<?php
$page_title = "Dashboard";
require_once 'header.php';

// Ambil Statistik
// 1. Jumlah User
$total_users = $mysqli->query("SELECT COUNT(id) as total FROM users")->fetch_assoc()['total'];

// 2. Jumlah Produk
$total_products = $mysqli->query("SELECT COUNT(id) as total FROM products")->fetch_assoc()['total'];

// 3. Jumlah Pesanan
$total_orders = $mysqli->query("SELECT COUNT(id) as total FROM orders")->fetch_assoc()['total'];

// 4. Total Pendapatan (hanya dari pesanan yang selesai)
$total_revenue = $mysqli->query("SELECT SUM(total_harga) as total FROM orders WHERE status = 'selesai'")->fetch_assoc()['total'];
$total_revenue = $total_revenue ? $total_revenue : 0;

?>

<h1 class="mb-4">Dashboard</h1>

<div class="row">
    <!-- Card Jumlah User -->
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title"><?php echo $total_users; ?></h5>
                        <p class="card-text">Total Pengguna</p>
                    </div>
                    <i class="fas fa-users fa-3x"></i>
                </div>
            </div>
            <a href="users.php" class="card-footer text-white text-decoration-none">
                Lihat Detail <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <!-- Card Jumlah Produk -->
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-success">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title"><?php echo $total_products; ?></h5>
                        <p class="card-text">Total Produk</p>
                    </div>
                    <i class="fas fa-box fa-3x"></i>
                </div>
            </div>
            <a href="products.php" class="card-footer text-white text-decoration-none">
                Lihat Detail <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <!-- Card Jumlah Pesanan -->
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title"><?php echo $total_orders; ?></h5>
                        <p class="card-text">Total Pesanan</p>
                    </div>
                    <i class="fas fa-shopping-cart fa-3x"></i>
                </div>
            </div>
            <a href="orders.php" class="card-footer text-white text-decoration-none">
                Lihat Detail <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <!-- Card Total Pendapatan -->
    <div class="col-md-3 mb-4">
        <div class="card text-white bg-danger">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title">Rp <?php echo number_format($total_revenue, 0, ',', '.'); ?></h5>
                        <p class="card-text">Total Pendapatan</p>
                    </div>
                    <i class="fas fa-dollar-sign fa-3x"></i>
                </div>
            </div>
            <a href="orders.php" class="card-footer text-white text-decoration-none">
                Lihat Detail <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>
