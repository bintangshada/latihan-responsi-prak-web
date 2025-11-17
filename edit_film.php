<?php
include('koneksi.php');
if (isset($_GET['id'])) {
    $id_film = $_GET['id'];
    $sql = "SELECT * FROM film WHERE id_film=$id_film";
    $result = $conn->query($sql);
    $film = $result->fetch_assoc();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_film = $_POST['id_film'];
    $judul_film = $_POST['judul_film'];
    $sutradara = $_POST['sutradara'];
    $harga_tiket = $_POST['harga_tiket'];

    $sql = "UPDATE film SET judul_film='$judul_film', sutradara='$sutradara', harga_tiket='$harga_tiket' WHERE id_film=$id_film";
    $conn->query($sql);
    header('Location: index.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Film</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header-section">
        <div class="container">
            <h1 class="header-title">Edit Film</h1>
            <p class="header-subtitle">Perbarui informasi film</p>
        </div>
    </div>

    <div class="container mt-4">
        <div class="form-container">
            <form method="post">
                <input type="hidden" name="id_film" value="<?= $film['id_film'] ?>">
                
                <div class="form-group">
                    <label for="id_film_display">ID Film</label>
                    <input type="text" class="form-control" id="id_film_display" value="<?= $film['id_film'] ?>" readonly>
                </div>
                
                <div class="form-group">
                    <label for="judul_film">Judul Film</label>
                    <input type="text" class="form-control" id="judul_film" name="judul_film" value="<?= $film['judul_film'] ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="sutradara">Sutradara</label>
                    <input type="text" class="form-control" id="sutradara" name="sutradara" value="<?= $film['sutradara'] ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="harga_tiket">Harga Tiket (Rp)</label>
                    <input type="number" class="form-control" id="harga_tiket" name="harga_tiket" value="<?= $film['harga_tiket'] ?>" required>
                </div>
                
                <div class="button-group">
                    <button type="submit" class="btn btn-success">Perbarui</button>
                    <a href="index.php" class="btn btn-secondary">Kembali</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
