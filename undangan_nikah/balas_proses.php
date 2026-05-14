<?php
include 'koneksi.php';

if (isset($_POST['id']) && isset($_POST['balasan'])) {
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $balasan = mysqli_real_escape_string($conn, $_POST['balasan']);

    // Query untuk mengupdate kolom balasan berdasarkan ID
    $query = "UPDATE rsvp SET balasan = '$balasan' WHERE id = '$id'";

    if (mysqli_query($conn, $query)) {
        echo "success";
    } else {
        echo "error";
    }
} else {
    echo "invalid request";
}
?>