<?php
include('koneksi.php');
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul_film = $_POST['judul_film'];
    $sutradara = $_POST['sutradara'];
    $harga_tiket = $_POST['harga_tiket'];

    $sql = "INSERT INTO film (judul_film, sutradara, harga_tiket) VALUES ('$judul_film', '$sutradara', '$harga_tiket')";
    $conn->query($sql);
    header('Location: index.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Film</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header-section">
        <div class="container">
            <h1 class="header-title">Tambah Film Baru</h1>
            <p class="header-subtitle">Isi form untuk menambahkan film</p>
        </div>
    </div>

    <div class="container mt-4">
        <div class="form-container">
            <form method="post">
                <div class="form-group">
                    <label for="judul_film">Judul Film</label>
                    <input type="text" class="form-control" id="judul_film" name="judul_film" required>
                </div>
                <div class="form-group">
                    <label for="sutradara">Sutradara</label>
                    <input type="text" class="form-control" id="sutradara" name="sutradara" required>
                </div>
                <div class="form-group">
                    <label for="harga_tiket">Harga Tiket (Rp)</label>
                    <input type="number" class="form-control" id="harga_tiket" name="harga_tiket" required>
                </div>
                <div class="button-group">
                    <button type="submit" class="btn btn-success">Simpan</button>
                    <a href="index.php" class="btn btn-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
