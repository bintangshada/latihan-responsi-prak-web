<?php
session_start();
include('koneksi.php');

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

$sql = "SELECT * FROM film";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Film Bioskop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header-section">
        <div class="container">
            <h1 class="header-title">Manajemen Film Bioskop</h1>
            <p class="header-subtitle">Selamat datang, Sigma Boy! | <a href="logout.php" class="logout-link">Logout</a></p>
        </div>
    </div>

    <div class="container mt-4">
        <a href="add_film.php" class="btn btn-success mb-3">Tambah Film</a>        <div class="table-container">
            <table class="table table-hover">
                <thead class="table-header">
                    <tr>
                        <th>ID</th>
                        <th>Judul Film</th>
                        <th>Sutradara</th>
                        <th>Harga Tiket</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $total = 0;
                    while($row = $result->fetch_assoc()): 
                        $total += $row['harga_tiket'];
                    ?>
                        <tr>
                            <td><?= $row['id_film'] ?></td>
                            <td><?= $row['judul_film'] ?></td>
                            <td><?= $row['sutradara'] ?></td>
                            <td>Rp <?= number_format($row['harga_tiket'], 0, ',', '.') ?></td>
                            <td>
                                <a href="edit_film.php?id=<?= $row['id_film'] ?>" class="action-link">Edit</a> | 
                                <a href="delete_film.php?id=<?= $row['id_film'] ?>" class="action-link danger">Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
                <tfoot class="table-footer">
                    <tr>
                        <td colspan="3" class="total-label">Total Harga Tiket</td>
                        <td class="total-value" colspan="2">Rp <?= number_format($total, 0, ',', '.') ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</body>
</html>
