<?php
include 'koneksi.php';

// Fitur Like
if (isset($_POST['action']) && $_POST['action'] == 'like') {
    $id = $_POST['id'];
    mysqli_query($conn, "UPDATE rsvp SET likes = likes + 1 WHERE id = $id");
    echo "success";
}

// Fitur Balas (Hanya dipanggil admin)
if (isset($_POST['action']) && $_POST['action'] == 'balas') {
    $id_rsvp = $_POST['id_rsvp'];
    $pesan = mysqli_real_escape_string($conn, $_POST['pesan']);
    mysqli_query($conn, "INSERT INTO balasan_admin (id_rsvp, pesan_balasan) VALUES ('$id_rsvp', '$pesan')");
    echo "success";
}
?>