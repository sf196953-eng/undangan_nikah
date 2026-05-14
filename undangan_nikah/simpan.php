<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. Amankan input teks dari SQL Injection
    $nama   = mysqli_real_escape_string($conn, $_POST['nama']);
    $ucapan = mysqli_real_escape_string($conn, $_POST['ucapan']);
    
    // 2. Pastikan jumlah adalah angka (integer) untuk keamanan
    $jumlah = (int)$_POST['jumlah'];

    // 3. Logika Mapping Status: 
    // Ini memastikan jika form mengirim "Hadir", database tetap mencatat "Attended"
    $status_raw = $_POST['status'];
    if ($status_raw == 'Hadir' || $status_raw == 'Attended') {
        $status = 'Attended';
    } else {
        $status = 'Absent';
    }

    // 4. Jalankan Query
    $query = "INSERT INTO rsvp (nama, status, jumlah, ucapan, tanggal) 
              VALUES ('$nama', '$status', '$jumlah', '$ucapan', NOW())";
    
    // 5. Kembalikan respon ke JavaScript
    if (mysqli_query($conn, $query)) {
        echo "success";
    } else {
        echo "error";
    }
}
?>