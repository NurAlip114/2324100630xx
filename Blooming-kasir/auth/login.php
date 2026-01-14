<?php
session_start();
require '../config/koneksi.php'; // pastikan di file koneksi, variabelnya juga $conn

$err = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $u = trim($_POST['username']);
    $p = trim($_POST['password']);

    // Query menggunakan $conn
    $stmt = mysqli_prepare($conn, "SELECT * FROM user WHERE Username=? AND Password=? LIMIT 1");
    mysqli_stmt_bind_param($stmt, "ss", $u, $p);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $r = mysqli_fetch_assoc($res);

    if($r){
        $_SESSION['Username'] = $r['Username'];
        $_SESSION['Level'] = strtolower($r['Level']);

        if($_SESSION['Level'] == 'administrator'){
            header("Location: ../admin/dashboard.php");
        } else {
            header("Location: ../kasir/dashboard.php");
        }
        exit;
    } else {
        $err = "Username atau Password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login - Blooming Memories</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
    display: flex;
    align-items: center;
    justify-content: center;
    height: 100vh;
    background-color: #efeeeeff;
}
.card{
  background-color: #e4e1e1ff;
}
</style>
</head>
<body>
<div class="card p-4 w-100" style="max-width:400px;">
    <h4 class="text-center mb-3">Blooming Memories - Kasir</h4>

    <?php if($err): ?>
      <div class="alert alert-danger py-2 text-center"><?= $err ?></div>
    <?php endif; ?>

    <form method="post">
      <div class="mb-3">
        <label class="form-label">Username</label>
        <input name="username" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input name="password" type="password" class="form-control" required>
      </div>
      <button class="btn btn-primary w-100">Login</button>
    </form>
</div>
</body>
</html>
