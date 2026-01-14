<?php
include "header_admin.php";
require "../config/koneksi.php";

$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM user"));
?>


<div class="card p-4 shadow-lg">
    <h1>Haloo Anda Login Sebagai <?= $_SESSION['Level']?></h1>
    <p>Semoga Kamu jadi Owner/Admin Yang baik</p>
</div>