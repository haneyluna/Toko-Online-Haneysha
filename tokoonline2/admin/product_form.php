<?php
$page_title = "Form Produk";
require_once 'header.php';

// Inisialisasi variabel
$nama = $harga = $stok = $deskripsi = $gambar = '';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$is_edit = $id > 0;

// Jika ini adalah mode edit, ambil data produk
if ($is_edit) {
    $sql = "SELECT nama, harga, stok, deskripsi, gambar FROM products WHERE id = ?";
    if ($stmt = $mysqli->prepare($sql)) {
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($product = $result->fetch_assoc()) {
            extract($product);
        } else {
            echo "<div class='alert alert-danger'>Produk tidak ditemukan.</div>";
            require_once 'footer.php';
            exit;
        }
        $stmt->close();
    }
}

// Proses form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $deskripsi = $_POST['deskripsi'];
    $gambar_lama = $_POST['gambar_lama'];

    // Handle upload gambar
    $gambar_nama = $gambar_lama;
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] == 0) {
        $target_dir = "../assets/img/";
        $gambar_nama = basename($_FILES["gambar"]["name"]);
        $target_file = $target_dir . $gambar_nama;
        // Pindahkan file yang diupload
        move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file);
    }

    if ($is_edit) {
        // Update produk
        $sql = "UPDATE products SET nama = ?, harga = ?, stok = ?, deskripsi = ?, gambar = ? WHERE id = ?";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("sdisssi", $nama, $harga, $stok, $deskripsi, $gambar_nama, $id);
    } else {
        // Insert produk baru
        $sql = "INSERT INTO products (nama, harga, stok, deskripsi, gambar) VALUES (?, ?, ?, ?, ?)";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("sdiss", $nama, $harga, $stok, $deskripsi, $gambar_nama);
    }

    if ($stmt->execute()) {
        header("location: products.php");
        exit;
    } else {
        echo "<div class='alert alert-danger'>Terjadi kesalahan. Gagal menyimpan produk.</div>";
    }
    $stmt->close();
}

?>

<h1 class="mb-4"><?php echo $is_edit ? 'Edit' : 'Tambah'; ?> Produk</h1>

<div class="card">
    <div class="card-body">
        <form action="product_form.php<?php echo $is_edit ? '?id='.$id : ''; ?>" method="post" enctype="multipart/form-data">
            <input type="hidden" name="gambar_lama" value="<?php echo htmlspecialchars($gambar); ?>">
            
            <div class="mb-3">
                <label for="nama" class="form-label">Nama Produk</label>
                <input type="text" class="form-control" id="nama" name="nama" value="<?php echo htmlspecialchars($nama); ?>" required>
            </div>
            <div class="mb-3">
                <label for="harga" class="form-label">Harga</label>
                <input type="number" class="form-control" id="harga" name="harga" value="<?php echo htmlspecialchars($harga); ?>" required>
            </div>
            <div class="mb-3">
                <label for="stok" class="form-label">Stok</label>
                <input type="number" class="form-control" id="stok" name="stok" value="<?php echo htmlspecialchars($stok); ?>" required>
            </div>
            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4"><?php echo htmlspecialchars($deskripsi); ?></textarea>
            </div>
            <div class="mb-3">
                <label for="gambar" class="form-label">Gambar Produk</label>
                <input type="file" class="form-control" id="gambar" name="gambar">
                <?php if ($is_edit && $gambar): ?>
                    <p class="mt-2">Gambar saat ini: <img src="../assets/img/<?php echo htmlspecialchars($gambar); ?>" width="100"></p>
                <?php endif; ?>
            </div>

            <a href="products.php" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary"><?php echo $is_edit ? 'Update' : 'Simpan'; ?></button>
        </form>
    </div>
</div>

<?php require_once 'footer.php'; ?>
