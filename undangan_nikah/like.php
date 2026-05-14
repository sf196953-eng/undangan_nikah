<?php
include 'koneksi.php';

if (isset($_POST['id'])) {
    $id = intval($_POST['id']);
    
    // UPDATE likes dengan menjumlahkan nilai yang sudah ada
    $sql = "UPDATE rsvp SET likes = likes + 1 WHERE id = $id";
    
    if (mysqli_query($conn, $sql)) {
        echo "success";
    } else {
        echo "error";
    }
}
?>