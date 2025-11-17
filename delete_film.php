<?php
include('koneksi.php');

if (isset($_GET['id'])) {
    $id_film = $_GET['id'];
    
    $sql = "DELETE FROM film WHERE id_film = $id_film";
    
    if ($conn->query($sql) === TRUE) {
        header('Location: index.php');
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
} else {
    header('Location: index.php');
    exit;
}
?>
