<?php
$page_title = "Manajemen Pesanan";
require_once 'header.php';

// Proses update status jika ada form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_status'])) {
    $order_id = (int)$_POST['order_id'];
    $status = $_POST['status'];

    $sql_update = "UPDATE orders SET status = ? WHERE id = ?";
    $stmt_update = $mysqli->prepare($sql_update);
    $stmt_update->bind_param("si", $status, $order_id);
    $stmt_update->execute();
    $stmt_update->close();
    
    // Redirect untuk menghindari resubmit form
    header("Location: orders.php");
    exit;
}

// Ambil semua pesanan dengan join ke tabel user
$sql = "SELECT o.id, u.nama as user_nama, o.order_date, o.total_harga, o.status 
        FROM orders o 
        JOIN users u ON o.user_id = u.id 
        ORDER BY o.order_date DESC";
$result = $mysqli->query($sql);

$status_options = ['menunggu', 'diproses', 'selesai', 'dibatalkan'];

?>

<h1 class="mb-4">Manajemen Pesanan</h1>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>ID Pesanan</th>
                        <th>Nama User</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td>#<?php echo $row['id']; ?></td>
                                <td><?php echo htmlspecialchars($row['user_nama']); ?></td>
                                <td><?php echo date("d M Y", strtotime($row['order_date'])); ?></td>
                                <td>Rp <?php echo number_format($row['total_harga'], 0, ',', '.'); ?></td>
                                <td><span class="badge bg-info"><?php echo ucfirst($row['status']); ?></span></td>
                                <td>
                                    <form action="orders.php" method="POST" class="d-inline-flex">
                                        <input type="hidden" name="order_id" value="<?php echo $row['id']; ?>">
                                        <select name="status" class="form-select form-select-sm me-2" style="width: 120px;">
                                            <?php foreach($status_options as $status): ?>
                                                <option value="<?php echo $status; ?>" <?php echo ($row['status'] == $status) ? 'selected' : ''; ?>><?php echo ucfirst($status); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button type="submit" name="update_status" class="btn btn-sm btn-primary">Update</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">Belum ada pesanan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>
