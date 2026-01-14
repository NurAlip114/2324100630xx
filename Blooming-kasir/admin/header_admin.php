<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if(!isset($_SESSION['Level']) || $_SESSION['Level'] != 'administrator'){
    header("Location: ../auth/login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel - Blooming Memories</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
        }
        .navbar{
          background-color: #7aadffff;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand">
  <div class="container">
    <a class="navbar-brand fw-bold" href="dashboard.php">Blooming Memories</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarAdmin">
      <span class="navbar-toggler-icon">
    </button>
    <div class="collapse navbar-collapse" id="navbarAdmin">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a href="dashboard.php" class="nav-link">Dashboard</a></li>
        <li class="nav-item"><a href="produk.php" class="nav-link">Produk</a></li>
        <li class="nav-item"><a href="user.php" class="nav-link">User</a></li>
        <li class="nav-item"><a href="pelanggan.php" class="nav-link">Pelanggan</a></li>
        <li class="nav-item"><a href="laporan.php" class="nav-link">Laporan</a></li>
      </ul>
      <div class="d-flex align-items-center">
        </span>
        <span class="me-3 fw-semibold text-dark">Hallo <?= $_SESSION['Username']; ?></span>
        <a href="../auth/logout.php" class="btn btn-sm btn-danger">Logout</a>
      </div>
    </div>
  </div>
</nav>

<div class="container mt-4">
