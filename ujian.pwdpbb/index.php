<?php 
include "config.php";

// Variabel pencarian
$keyword = "";
if (isset($_GET['search'])) {
    $keyword = mysqli_real_escape_string($koneksi, $_GET['search']);
}

// Query dengan pengecekan error
$query = "SELECT * FROM tbl_namaanda2 
          WHERE nama LIKE '%$keyword%' 
          OR nip LIKE '%$keyword%'";

$result = mysqli_query($koneksi, $query);

if (!$result) {
    die("<h3>Error Query: " . mysqli_error($koneksi) . "</h3>
         <p>Pastikan tabel <b>tbl_namaanda2</b> ada di database <b>$db</b></p>");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Dosen</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Data Dosen</h2>
        <a href="tambah.php" class="btn btn-success">+ Tambah Data</a>
    </div>

    <form class="mb-3" method="GET">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Cari NIP atau Nama..." value="<?= htmlspecialchars($keyword) ?>">
            <button class="btn btn-primary" type="submit">Cari</button>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-hover table-striped align-middle">
            <thead class="table-dark text-center">
                <tr>
                    <th>No</th>
                    <th>NIP</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php 
            if (mysqli_num_rows($result) == 0) { 
            ?>
                <tr>
                    <td colspan="5" class="text-center fst-italic">Belum ada data.</td>
                </tr>
            <?php 
            } else {
                $no = 1;
                while ($row = mysqli_fetch_assoc($result)) { 
            ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['nip']) ?></td>
                    <td><?= htmlspecialchars($row['nama']) ?></td>
                    <td><?= htmlspecialchars($row['alamat']) ?></td>
                    <td class="text-center">
                        <a href="detail.php?id=<?= $row['id'] ?>" class="btn btn-info btn-sm">Detail</a>
                        <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="hapus.php?id=<?= $row['id'] ?>" 
                           onclick="return confirm('Hapus data ini?')" 
                           class="btn btn-danger btn-sm">Hapus</a>
                    </td>
                </tr>
            <?php 
                } 
            }
            ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
