<?php
require_once "config.php";

// Jika user sudah login, redirect ke halaman utama
if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
    header("location: index.php");
    exit;
}

$nama = $email = $password = $alamat = $no_hp = "";
$nama_err = $email_err = $password_err = "";
$register_success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Validasi nama
    if (empty(trim($_POST["nama"]))) {
        $nama_err = "Nama tidak boleh kosong.";
    }

    // Validasi email
    if (empty(trim($_POST["email"]))) {
        $email_err = "Email tidak boleh kosong.";
    } else {
        // Cek apakah email sudah terdaftar
        $sql = "SELECT id FROM users WHERE email = ?";
        if ($stmt = $mysqli->prepare($sql)) {
            $stmt->bind_param("s", $param_email);
            $param_email = trim($_POST["email"]);
            if ($stmt->execute()) {
                $stmt->store_result();
                if ($stmt->num_rows == 1) {
                    $email_err = "Email ini sudah terdaftar.";
                } else {
                    $email = trim($_POST["email"]);
                }
            } else {
                echo "Oops! Terjadi kesalahan. Silakan coba lagi nanti.";
            }
            $stmt->close();
        }
    }

    // Validasi password
    if (empty(trim($_POST["password"]))) {
        $password_err = "Password tidak boleh kosong.";
    } elseif (strlen(trim($_POST["password"])) < 6) {
        $password_err = "Password minimal harus 6 karakter.";
    }

    // Ambil data lain (opsional)
    $alamat = trim($_POST['alamat']);
    $no_hp = trim($_POST['no_hp']);

    // Jika tidak ada error, insert ke database
    if (empty($nama_err) && empty($email_err) && empty($password_err)) {
        $sql = "INSERT INTO users (nama, email, password, alamat, no_hp) VALUES (?, ?, ?, ?, ?)";
        if ($stmt = $mysqli->prepare($sql)) {
            $stmt->bind_param("sssss", $param_nama, $param_email, $param_password, $param_alamat, $param_no_hp);
            
            $param_nama = trim($_POST["nama"]);
            $param_email = $email;
            $param_password = password_hash(trim($_POST["password"]), PASSWORD_DEFAULT); // Enkripsi password
            $param_alamat = $alamat;
            $param_no_hp = $no_hp;
            
            if ($stmt->execute()) {
                // Set session untuk pesan sukses dan redirect ke login
                $_SESSION['register_success'] = "Registrasi berhasil! Silakan login.";
                header("location: login.php");
                exit();
            } else {
                echo "Terjadi kesalahan. Gagal mendaftar.";
            }
            $stmt->close();
        }
    }
    $mysqli->close();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - Toko Kue</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card my-5">
                <div class="card-body p-5">
                    <h2 class="text-center mb-4">Buat Akun Baru</h2>
                    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" id="nama" class="form-control <?php echo (!empty($nama_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $nama; ?>">
                            <span class="invalid-feedback"><?php echo $nama_err; ?></span>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Alamat Email</label>
                            <input type="email" name="email" id="email" class="form-control <?php echo (!empty($email_err)) ? 'is-invalid' : ''; ?>" value="<?php echo $email; ?>">
                            <span class="invalid-feedback"><?php echo $email_err; ?></span>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" name="password" id="password" class="form-control <?php echo (!empty($password_err)) ? 'is-invalid' : ''; ?>">
                            <span class="invalid-feedback"><?php echo $password_err; ?></span>
                        </div>
                        <div class="mb-3">
                            <label for="alamat" class="form-label">Alamat</label>
                            <textarea name="alamat" id="alamat" class="form-control"><?php echo $alamat; ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="no_hp" class="form-label">No. HP</label>
                            <input type="text" name="no_hp" id="no_hp" class="form-control" value="<?php echo $no_hp; ?>">
                        </div>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Daftar</button>
                        </div>
                        <p class="text-center mt-3">Sudah punya akun? <a href="login.php">Login di sini</a></p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
