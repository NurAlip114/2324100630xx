<?php
include "header_admin.php";
require "../config/koneksi.php";

// tambah data
if(isset($_POST['tambah'])){
    $nama = trim($_POST['nama']);
    $alamat = trim($_POST['alamat']);
    $telepon = trim($_POST['telepon']);
    $jk = $_POST['jenis_kelamin'];

    $foto = '';
    if(isset($_FILES['foto']) && $_FILES['foto']['name']){
        $foto = time().'_'.basename($_FILES['foto']['name']);
        move_uploaded_file($_FILES['foto']['tmp_name'], "../assets/$foto");
    }

    mysqli_query($conn, "INSERT INTO pelanggan(NamaPelanggan, Alamat, NomorTelepon, JenisKelamin, Foto) VALUES(
        '$nama','$alamat','$telepon','$jk','$foto'
    )");
    header("Location: pelanggan.php");
    exit;
}

// edit data
if(isset($_POST['edit'])){
    $id = $_POST['id'];
    $nama = trim($_POST['nama']);
    $alamat = trim($_POST['alamat']);
    $telepon = trim($_POST['telepon']);
    $jk = $_POST['jenis_kelamin'];

    $r_old = mysqli_fetch_assoc(mysqli_query($conn,"SELECT Foto FROM pelanggan WHERE PelangganID='$id'"));
    $foto = $r_old['Foto'];

    if(isset($_FILES['foto']) && $_FILES['foto']['name']){
        if($foto && file_exists("../assets/$foto")) unlink("../assets/$foto");
        $foto = time().'_'.basename($_FILES['foto']['name']);
        move_uploaded_file($_FILES['foto']['tmp_name'], "../assets/$foto");
    }

    mysqli_query($conn, "UPDATE pelanggan SET NamaPelanggan='$nama', Alamat='$alamat', NomorTelepon='$telepon', JenisKelamin='$jk', Foto='$foto' WHERE PelangganID='$id'");
    header("Location: pelanggan.php");
    exit;
}

// hapus data
if(isset($_GET['hapus'])){
    $id = $_GET['hapus'];
    $r = mysqli_fetch_assoc(mysqli_query($conn,"SELECT Foto FROM pelanggan WHERE PelangganID='$id'"));
    if($r['Foto'] && file_exists("../assets/".$r['Foto'])) unlink("../assets/".$r['Foto']);
    mysqli_query($conn,"DELETE FROM pelanggan WHERE PelangganID='$id'");
    header("Location: pelanggan.php");
    exit;
}

// data pelanggan
$data = mysqli_query($conn, "SELECT * FROM pelanggan ORDER BY PelangganID DESC");
?>

<h1 class="text-center fw-bold">Halaman Pelanggan</h1>

<div class="container mt-4">

    <!-- form tambah -->
    <div class="card mb-3">
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data" class="row g-2" id="formTambah">
                <div class="col-md-2">
                    <input type="text" name="nama" class="form-control" placeholder="Nama" required>
                </div>
                <div class="col-md-2">
                    <input type="text" name="alamat" class="form-control" placeholder="Alamat" required>
                </div>
                <div class="col-md-2">
                    <input type="text" name="telepon" class="form-control" placeholder="Telepon" required>
                </div>
                <div class="col-md-2">
                    <select name="jenis_kelamin" class="form-select" required>
                        <option value="">JK</option>
                        <option value="Laki-laki">L</option>
                        <option value="Perempuan">P</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <input type="file" name="foto" class="form-control" id="fotoTambah">
                </div>
                <div class="col-md-2">
                    <button type="submit" name="tambah" class="btn btn-primary w-100">Tambah</button>
                </div>
            </form>
        </div>
    </div>

    <!-- tabel data -->
    <div class="card shadow-lg">
        <table class="table table-bordered text-center align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Pelanggan</th>
                    <th>Alamat</th>
                    <th>Nomor Telepon</th>
                    <th>Jenis Kelamin</th>
                    <th>Foto</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no =1;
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
                            <img src="../assets/<?= $r['Foto'] ?>" alt="" style="max-width:80px;">
                        <?php endif; ?>
                    </td>
                    <td>
                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editModal<?= $r['PelangganID'] ?>">Edit</button>
                        <a href="?hapus=<?= $r['PelangganID'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus data?')">Hapus</a>

                        <!--modal edit -->
                        <div class="modal fade" id="editModal<?= $r['PelangganID'] ?>" tabindex="-1">
                          <div class="modal-dialog">
                            <form method="post" enctype="multipart/form-data">
                                <input type="hidden" name="id" value="<?= $r['PelangganID'] ?>">
                                <div class="modal-content">
                                  <div class="modal-header">
                                    <h5 class="modal-title">Edit Pelanggan</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                  </div>
                                  <div class="modal-body">
                                    <input type="text" name="nama" class="form-control mb-2" value="<?= $r['NamaPelanggan'] ?>" required>
                                    <input type="text" name="alamat" class="form-control mb-2" value="<?= $r['Alamat'] ?>" required>
                                    <input type="text" name="telepon" class="form-control mb-2" value="<?= $r['NomorTelepon'] ?>" required>
                                    <select name="jenis_kelamin" class="form-select mb-2" required>
                                        <option value="Laki-laki" <?= $r['JenisKelamin']=='Laki-laki'?'selected':'' ?>>Laki-laki</option>
                                        <option value="Perempuan" <?= $r['JenisKelamin']=='Perempuan'?'selected':'' ?>>Perempuan</option>
                                    </select>
                                    <input type="file" name="foto" class="form-control">
                                  </div>
                                  <div class="modal-footer">
                                    <button type="submit" name="edit" class="btn btn-primary">Simpan</button>
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                  </div>
                                </div>
                            </form>
                          </div>
                        </div>

                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
// alert foto
    document.getElementById('formTambah').addEventListener('submit', function(e){
        var foto = document.getElementById('fotoTambah').files[0];
        if(!foto){
            e.preventDefault(); 
            alert('Silakan pilih foto terlebih dahulu!');
        }
    });
</script>
