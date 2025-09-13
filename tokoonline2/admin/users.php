<?php
$page_title = "Manajemen User";
require_once 'header.php';

// Proses update status jika ada form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_status'])) {
    $user_id = (int)$_POST['user_id'];
    $status = $_POST['status'];

    // Pastikan admin tidak menonaktifkan diri sendiri
    if ($user_id !== $_SESSION['id']) {
        $sql_update = "UPDATE users SET status = ? WHERE id = ?";
        $stmt_update = $mysqli->prepare($sql_update);
        $stmt_update->bind_param("si", $status, $user_id);
        $stmt_update->execute();
        $stmt_update->close();
    }
    
    // Redirect untuk menghindari resubmit form
    header("Location: users.php");
    exit;
}

// Ambil semua user
$sql = "SELECT id, nama, email, no_hp, status, role FROM users ORDER BY created_at DESC";
$result = $mysqli->query($sql);

?>

<h1 class="mb-4">Manajemen User</h1>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No. HP</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo htmlspecialchars($row['nama']); ?></td>
                                <td><?php echo htmlspecialchars($row['email']); ?></td>
                                <td><?php echo htmlspecialchars($row['no_hp']); ?></td>
                                <td><?php echo ucfirst($row['role']); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo $row['status'] == 'aktif' ? 'success' : 'danger'; ?>">
                                        <?php echo ucfirst($row['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($_SESSION['id'] !== $row['id']): // Admin tidak bisa mengubah status diri sendiri ?>
                                    <form action="users.php" method="POST" class="d-inline-flex">
                                        <input type="hidden" name="user_id" value="<?php echo $row['id']; ?>">
                                        <select name="status" class="form-select form-select-sm me-2" style="width: 120px;">
                                            <option value="aktif" <?php echo ($row['status'] == 'aktif') ? 'selected' : ''; ?>>Aktif</option>
                                            <option value="nonaktif" <?php echo ($row['status'] == 'nonaktif') ? 'selected' : ''; ?>>Nonaktif</option>
                                        </select>
                                        <button type="submit" name="update_status" class="btn btn-sm btn-primary">Update</button>
                                    </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center">Belum ada user terdaftar.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>
