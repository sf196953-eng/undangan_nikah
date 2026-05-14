<?php
session_start();

// 1. CEK LOGIN: Jika belum login, arahkan ke login.php
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

// 2. LOGIKA HAPUS DATA
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    mysqli_query($conn, "DELETE FROM rsvp WHERE id = '$id'");
    header("Location: admin.php");
    exit;
}

// 3. LOGIKA SIMPAN BALASAN: Menyesuaikan nama kolom 'balasan' sesuai database Anda
if (isset($_POST['kirim_balasan'])) {
    $id = intval($_POST['id_rsvp']);
    $balasan = mysqli_real_escape_string($conn, $_POST['isi_balasan']);
    
    // Pastikan nama kolom 'balasan' sesuai dengan di phpMyAdmin Anda
    mysqli_query($conn, "UPDATE rsvp SET balasan = '$balasan' WHERE id = '$id'");
    header("Location: admin.php");
    exit;
}

// 4. HITUNG TOTAL TAMU HADIR
$query_hadir = mysqli_query($conn, "SELECT SUM(jumlah) as total FROM rsvp WHERE status='Hadir'");
$data_hadir = mysqli_fetch_assoc($query_hadir);
$total_tamu = $data_hadir['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Adit & Reva</title>
    <style>
        :root {
            --primary: #e83e8c;
            --dark: #343a40;
            --light: #f8f9fa;
        }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 0;
        }

        .navbar {
            background-color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .navbar h2 { margin: 0; color: var(--primary); }

        .btn-logout {
            background-color: var(--dark);
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 5px;
            font-size: 14px;
            transition: 0.3s;
        }

        .btn-logout:hover { background-color: #000; }

        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .card-stats {
            background: white;
            padding: 20px;
            border-radius: 10px;
            border-left: 5px solid var(--primary);
            margin-bottom: 25px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }

        .card-stats h3 { margin: 0; color: #666; font-size: 16px; }
        .card-stats p { margin: 5px 0 0; font-size: 32px; font-weight: bold; color: var(--primary); }

        .table-responsive {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background-color: var(--primary);
            color: white;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        tr:hover { background-color: #fff9fb; }

        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .hadir { background: #d4edda; color: #155724; }
        .tidak-hadir { background: #f8d7da; color: #721c24; }

        .btn-hapus {
            color: #dc3545;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
        }

        .btn-hapus:hover { text-decoration: underline; }

        .like-badge { color: #e83e8c; font-weight: bold; font-size: 14px; display: flex; align-items: center; gap: 5px; }
        
        .form-balas { margin-top: 10px; display: flex; gap: 5px; }
        .input-balas { flex: 1; padding: 8px; border: 1px solid #ddd; border-radius: 4px; font-size: 12px; }
        .btn-submit-balas { background: var(--primary); color: white; border: none; padding: 5px 12px; border-radius: 4px; cursor: pointer; font-size: 11px; font-weight: bold; }
        
        .box-balasan { 
            font-size: 12px; 
            color: #555; 
            background: #fff0f5; 
            padding: 10px; 
            border-radius: 5px; 
            margin: 10px 0; 
            border-left: 3px solid var(--primary); 
            font-style: italic; 
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <h2>Admin Dashboard</h2>
        <a href="logout.php" class="btn-logout">Logout</a>
    </nav>

    <div class="container">
        <div class="card-stats">
            <h3>total guests will attend</h3>
            <p><?php echo $total_tamu; ?> <small style="font-size: 14px; color: #999;">Orang</small></p>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Name</th>
                        <th>Status</th>
                        <th>Likes</th>
                        <th>greetings & replies</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $query = mysqli_query($conn, "SELECT * FROM rsvp ORDER BY tanggal DESC");
                    
                    if (mysqli_num_rows($query) > 0) {
                        while($row = mysqli_fetch_assoc($query)) {
                            $status_class = ($row['status'] == 'Hadir') ? 'hadir' : 'tidak-hadir';
                            
                            // Ambil likes, jika null jadikan 0
                            $jml_like = isset($row['likes']) ? $row['likes'] : 0;
                            
                            echo "<tr>";
                            echo "<td>" . $no++ . "</td>";
                            echo "<td><strong>" . htmlspecialchars($row['nama']) . "</strong></td>";
                            echo "<td><span class='status-badge $status_class'>" . $row['status'] . "</span></td>";
                            
                            // Likes
                            echo "<td><div class='like-badge'>❤️ " . $jml_like . "</div></td>";
                            
                            // Ucapan & Fitur Balas
                            echo "<td>
                                    <div style='color: #444; font-size: 14px;'>" . nl2br(htmlspecialchars($row['ucapan'])) . "</div>";
                            
                            // Tampilkan balasan jika kolom 'balasan' tidak kosong
                            if (!empty($row['balasan'])) {
                                echo "<div class='box-balasan'><b>Balasan Admin:</b> " . htmlspecialchars($row['balasan']) . "</div>";
                            }

                            // Form Balas
                            echo "  <form method='POST' class='form-balas'>
                                        <input type='hidden' name='id_rsvp' value='" . $row['id'] . "'>
                                        <input type='text' name='isi_balasan' class='input-balas' placeholder='Tulis balasan baru/ubah...' required>
                                        <button type='submit' name='kirim_balasan' class='btn-submit-balas'>Reply</button>
                                    </form>
                                  </td>";

                            // Aksi Hapus
                            echo "<td>
                                    <a href='admin.php?hapus=" . $row['id'] . "' class='btn-hapus' onclick='return confirm(\"Yakin ingin menghapus pesan dari " . htmlspecialchars($row['nama']) . "?\")'>Deslete</a>
                                  </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6' style='text-align:center; padding: 30px; color: #999;'>Belum ada data konfirmasi tamu.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>