<?php
$page_title = "Pesanan Berhasil";
require_once 'header.php';

// Pastikan halaman ini diakses setelah membuat pesanan
if (!isset($_SESSION['latest_order_id'])) {
    header("location: index.php");
    exit;
}

$order_id = $_SESSION['latest_order_id'];

// Hapus session agar tidak bisa diakses lagi dengan refresh
unset($_SESSION['latest_order_id']);

?>

<div class="container my-5 text-center">
    <div class="alert alert-success" role="alert">
        <h4 class="alert-heading">Terima Kasih!</h4>
        <p>Pesanan Anda telah berhasil kami terima.</p>
        <hr>
        <p class="mb-0">Nomor Pesanan Anda adalah: <strong>#<?php echo $order_id; ?></strong></p>
    </div>

    <p>Kami akan segera memproses pesanan Anda. Anda dapat melihat detail pesanan di halaman profil Anda.</p>

    <a href="index.php" class="btn btn-primary mt-3">Lanjutkan Belanja</a>
</div>

<?php require_once 'footer.php'; ?>
