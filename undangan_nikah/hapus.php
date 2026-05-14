<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Perintah SQL untuk menghapus data berdasarkan ID
    $query = "DELETE FROM rsvp WHERE id = '$id'";

    if (mysqli_query($conn, $query)) {
        // Jika berhasil, balikkan ke halaman admin
        header("Location: admin.php?pesan=terhapus");
    } else {
        echo "Gagal menghapus data: " . mysqli_error($conn);
    }
}
?>