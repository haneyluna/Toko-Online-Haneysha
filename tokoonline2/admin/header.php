<?php
require_once '../config.php';

// Autentikasi Admin
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION['role'] !== 'admin') {
    header("location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - <?php echo isset($page_title) ? $page_title : 'Toko Kue Online'; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        body {
            display: flex;
            min-height: 100vh;
            flex-direction: column;
        }
        .sidebar {
            width: 250px;
            background-color: #343a40;
            color: white;
        }
        .sidebar a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
        }
        .sidebar a:hover, .sidebar .active a {
            color: white;
            background-color: #495057;
        }
        .content {
            flex: 1;
        }
    </style>
</head>
<body>

<div class="d-flex w-100">
    <!-- Sidebar -->
    <div class="sidebar p-3">
        <h4>Admin Panel</h4>
        <hr>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link" href="index.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="products.php"><i class="fas fa-box"></i> Manajemen Produk</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="orders.php"><i class="fas fa-shopping-cart"></i> Manajemen Pesanan</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="users.php"><i class="fas fa-users"></i> Manajemen User</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="../index.php" target="_blank"><i class="fas fa-globe"></i> Lihat Situs</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </li>
        </ul>
    </div>

    <!-- Konten Utama -->
    <div class="content p-4">
