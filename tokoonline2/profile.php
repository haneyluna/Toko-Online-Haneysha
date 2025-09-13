<?php
$page_title = "Profil Saya";
require_once 'header.php';

// Wajib login
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("location: login.php");
    exit;
}

$user_id = $_SESSION['id'];

// Ambil data user
$sql_user = "SELECT nama, email, alamat, no_hp FROM users WHERE id = ?";
$stmt_user = $mysqli->prepare($sql_user);
$stmt_user->bind_param("i", $user_id);
$stmt_user->execute();
$user = $stmt_user->get_result()->fetch_assoc();
$stmt_user->close();

// Ambil riwayat pesanan user
$sql_orders = "SELECT id, order_date, total_harga, status FROM orders WHERE user_id = ? ORDER BY order_date DESC";
$stmt_orders = $mysqli->prepare($sql_orders);
$stmt_orders->bind_param("i", $user_id);
$stmt_orders->execute();
$orders = $stmt_orders->get_result();

?>

<div class="container my-5">
    <h2 class="mb-4">Profil Saya</h2>

    <!-- Informasi Profil -->
    <div class="card mb-4">
        <div class="card-header">
            Informasi Akun
        </div>
        <div class="card-body">
            <p><strong>Nama:</strong> <?php echo htmlspecialchars($user['nama']); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
            <p><strong>Alamat:</strong> <?php echo nl2br(htmlspecialchars($user['alamat'])); ?></p>
            <p><strong>No. HP:</strong> <?php echo htmlspecialchars($user['no_hp']); ?></p>
            <a href="#" class="btn btn-sm btn-primary">Edit Profil</a> <!-- TODO: Buat halaman edit profil -->
        </div>
    </div>

    <!-- Riwayat Pesanan -->
    <h3 class="mb-3">Riwayat Pesanan</h3>
    <div class="accordion" id="accordionOrders">
        <?php if ($orders->num_rows > 0): ?>
            <?php while($order = $orders->fetch_assoc()): ?>
                <div class="accordion-item">
                    <h2 class="accordion-header" id="heading<?php echo $order['id']; ?>">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo $order['id']; ?>" aria-expanded="false" aria-controls="collapse<?php echo $order['id']; ?>">
                            <strong>Pesanan #<?php echo $order['id']; ?></strong> &nbsp; (<?php echo date("d M Y", strtotime($order['order_date'])); ?>) - Rp <?php echo number_format($order['total_harga'], 0, ',', '.'); ?> - <span class="badge bg-info ms-2"><?php echo ucfirst($order['status']); ?></span>
                        </button>
                    </h2>
                    <div id="collapse<?php echo $order['id']; ?>" class="accordion-collapse collapse" aria-labelledby="heading<?php echo $order['id']; ?>" data-bs-parent="#accordionOrders">
                        <div class="accordion-body">
                            <h6>Detail Pesanan:</h6>
                            <?php
                            // Ambil detail untuk setiap pesanan
                            $sql_details = "SELECT p.nama, od.jumlah, od.harga FROM order_details od JOIN products p ON od.product_id = p.id WHERE od.order_id = ?";
                            $stmt_details = $mysqli->prepare($sql_details);
                            $stmt_details->bind_param("i", $order['id']);
                            $stmt_details->execute();
                            $details = $stmt_details->get_result();
                            ?>
                            <ul class="list-group">
                                <?php while($detail = $details->fetch_assoc()): ?>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <?php echo htmlspecialchars($detail['nama']); ?> (x<?php echo $detail['jumlah']; ?>)
                                        <span>Rp <?php echo number_format($detail['harga'] * $detail['jumlah'], 0, ',', '.'); ?></span>
                                    </li>
                                <?php endwhile; ?>
                            </ul>
                            <?php $stmt_details->close(); ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="alert alert-info">Anda belum memiliki riwayat pesanan.</div>
        <?php endif; ?>
    </div>

</div>

<?php 
$stmt_orders->close();
require_once 'footer.php'; 
?>
