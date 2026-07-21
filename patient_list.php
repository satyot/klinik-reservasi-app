<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "omah_bayi_baby_spa";
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$message = "";

// Tangkap pesan sukses dari proses edit
if (isset($_GET['status']) && $_GET['status'] == 'edited') {
    $message = "<div class='alert-success'>Data pasien berhasil diperbarui.</div>";
}

if (isset($_GET['delete_id'])) {
    $deleteId = $_GET['delete_id'];
    $deleteQuery = $conn->prepare("DELETE FROM patients WHERE id = ?");
    $deleteQuery->bind_param("i", $deleteId);
    if ($deleteQuery->execute()) {
        $message = "<div class='alert-success'>Data pasien berhasil dihapus.</div>";
    } else {
        $message = "<div class='alert-error'>Error: " . $conn->error . "</div>";
    }
}

$searchQuery = '';
if (isset($_GET['search'])) {
    $searchQuery = $_GET['search'];
}

$sql = $conn->prepare("SELECT * FROM patients WHERE baby_name LIKE CONCAT('%', ?, '%') OR phone_number LIKE CONCAT('%', ?, '%') ORDER BY id DESC");
$sql->bind_param("ss", $searchQuery, $searchQuery);
$sql->execute();
$result = $sql->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pasien | Omah Bayi</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style_pasien.css">
    <style>
        /* Tambahan style untuk tombol edit */
        .btn-edit {
            display: inline-block;
            color: #0284c7;
            text-decoration: none;
            font-weight: 800;
            font-size: 13px;
            padding: 8px 16px;
            border-radius: 8px;
            background-color: #e0f2fe;
            transition: 0.3s;
            margin-right: 5px;
        }
        .btn-edit:hover { background-color: #bae6fd; color: #0369a1; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header-title">
            <h2>Daftar Pasien Omah Bayi</h2>
        </div>

        <?php echo $message; ?>

        <div class="top-controls">
            <form method="get" action="" class="search-form">
                <input type="text" name="search" placeholder="Cari nama pasien atau no HP..." value="<?php echo htmlspecialchars($searchQuery); ?>" required>
                <button type="submit" class="btn-search">Cari</button>
            </form>
            
            <?php if (!empty($searchQuery)): ?>
                <a href="patient_list.php" class="btn-clear">Reset</a>
            <?php endif; ?>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Nama Pasien</th>
                        <th>Usia (Bulan)</th>
                        <th>Nomor Telepon</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td><strong>" . htmlspecialchars($row['baby_name']) . "</strong></td>";
                            echo "<td>" . htmlspecialchars($row['baby_age']) . " Bulan</td>";
                            echo "<td>" . htmlspecialchars($row['phone_number']) . "</td>";
                            echo "<td>
                                    <a href='edit_patient.php?id=" . $row['id'] . "' class='btn-edit'>Edit</a>
                                    <a href='patient_list.php?delete_id=" . $row['id'] . "' class='btn-delete' onclick='return confirm(\"Apakah Anda yakin ingin menghapus data pasien ini beserta histori reservasinya?\")'>Hapus</a>
                                  </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4' style='text-align: center; color: #64748b;'>Tidak ada pasien yang ditemukan.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <div class="back-button">
            <a href="dashboard.php">← Kembali ke Dashboard</a>
        </div>
    </div>
</body>
</html>
<?php $conn->close(); ?>