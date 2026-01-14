<?php
include "header_kasir.php";
require "../config/koneksi.php";

$id = $_GET['id'] ?? 0;

$fotoData = mysqli_fetch_assoc(mysqli_query($conn,"SELECT Foto FROM pelanggan WHERE PelangganID='$id'"));
$data = mysqli_query($conn, "SELECT * FROM pelanggan ORDER BY PelangganID DESC");
?>

<h1 class="text-center fw-bold">Halaman Pelanggan</h1>
<div class="container mt-4">
    <div class="card">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>Nomor Telepon</th>
                    <th>Jenis Kelamin</th>
                    <th>Foto</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no=1;
                while($r = mysqli_fetch_assoc($data)):
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($r['NamaPelanggan']) ?></td>
                    <td><?= htmlspecialchars($r['Alamat']) ?></td>
                    <td><?= htmlspecialchars($r['NomorTelepon']) ?></td>
                    <td><?= htmlspecialchars($r['JenisKelamin']) ?></td>
                    <td>
                        <?php if($r['Foto']): ?>
                            <img src="../assets/<?= $r['Foto'] ?>" style="max-width:80px;">
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
