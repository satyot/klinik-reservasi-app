<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$mysqli = new mysqli("localhost", "root", "", "omah_bayi_baby_spa");

if ($mysqli->connect_error) {
    die("Koneksi gagal: " . $mysqli->connect_error);
}

$delete_message = "";
if (isset($_GET['delete_id'])) {
    $deleteId = $_GET['delete_id'];
    $deleteQuery = "DELETE FROM reservations WHERE id = ?";
    $stmt = $mysqli->prepare($deleteQuery);
    $stmt->bind_param("i", $deleteId);
    if ($stmt->execute()) {
        $delete_message = "<div style='background-color: #dcfce7; color: #16a34a; padding: 12px; border-radius: 12px; margin-bottom: 25px; font-weight: 700;'>Reservasi berhasil dihapus.</div>";
    } else {
        $delete_message = "<div style='background-color: #fee2e2; color: #ef4444; padding: 12px; border-radius: 12px; margin-bottom: 25px; font-weight: 700;'>Gagal menghapus reservasi.</div>";
    }
    $stmt->close();
}

$filter_date = isset($_GET['filter_date']) ? $_GET['filter_date'] : null;

// Query Dasar
$base_query = "SELECT reservations.id, patients.baby_name, treatments.treatment_name, reservations.appointment_date, reservations.appointment_time, reservations.status 
               FROM reservations 
               JOIN patients ON reservations.patient_id = patients.id
               JOIN treatments ON reservations.treatment_id = treatments.id";

// Membagi Query Menjadi Dua (Aktif dan Selesai)
if ($filter_date) {
    $q_active = $mysqli->prepare($base_query . " WHERE reservations.appointment_date = ? AND reservations.status != 'completed' ORDER BY reservations.appointment_time ASC");
    $q_active->bind_param("s", $filter_date);
    
    $q_completed = $mysqli->prepare($base_query . " WHERE reservations.appointment_date = ? AND reservations.status = 'completed' ORDER BY reservations.appointment_time ASC");
    $q_completed->bind_param("s", $filter_date);
} else {
    $q_active = $mysqli->prepare($base_query . " WHERE reservations.status != 'completed' ORDER BY reservations.appointment_date DESC, reservations.appointment_time ASC");
    $q_completed = $mysqli->prepare($base_query . " WHERE reservations.status = 'completed' ORDER BY reservations.appointment_date DESC, reservations.appointment_time ASC");
}

$q_active->execute();
$result_active = $q_active->get_result();

$q_completed->execute();
$result_completed = $q_completed->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Reservasi | Omah Bayi</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* [Gaya CSS Tabel Modern yang sama persis seperti sebelumnya] */
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Nunito', sans-serif; background-color: #f8fafc; color: #334155; padding: 40px 20px; }
        .container { max-width: 1100px; margin: 0 auto; background: #ffffff; padding: 40px; border-radius: 24px; box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05); }
        .header-title { text-align: center; margin-bottom: 35px; }
        .header-title h2 { color: #1e293b; font-size: 28px; font-weight: 800; }
        .top-controls, .filter-section { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; flex-wrap: wrap; gap: 15px; background: #f8fafc; padding: 20px; border-radius: 16px; border: 1px solid #e2e8f0; }
        .search-form, .filter form { display: flex; flex-grow: 1; align-items: center; gap: 15px; }
        .filter label { font-weight: 700; font-size: 14px; }
        input[type="text"], input[type="date"] { flex-grow: 1; padding: 12px 16px; font-family: 'Nunito', sans-serif; font-size: 15px; border: 1px solid #cbd5e1; border-radius: 12px; background-color: #ffffff; outline: none; transition: all 0.3s; }
        input[type="text"]:focus, input[type="date"]:focus { border-color: #60B5EF; box-shadow: 0 0 0 4px rgba(96, 181, 239, 0.15); }
        .btn-search, .btn-filter { padding: 12px 24px; background-color: #60B5EF; color: white; border: none; border-radius: 12px; cursor: pointer; font-weight: 800; font-size: 15px; transition: 0.3s; }
        .btn-search:hover, .btn-filter:hover { background-color: #4ba4e3; }
        .btn-clear { padding: 12px 24px; background-color: #ffffff; color: #475569; text-decoration: none; border: 1px solid #cbd5e1; border-radius: 12px; font-weight: 800; }
        .table-responsive { overflow-x: auto; margin-bottom: 40px; }
        
        /* Penambahan untuk judul kategori */
        .category-title { font-size: 18px; color: #1e293b; font-weight: 800; margin-bottom: 15px; display: flex; align-items: center; gap: 10px; }
        .category-title.active::before { content: ''; display: inline-block; width: 12px; height: 12px; background-color: #f59e0b; border-radius: 50%; }
        .category-title.completed::before { content: ''; display: inline-block; width: 12px; height: 12px; background-color: #10b981; border-radius: 50%; }

        table { width: 100%; border-collapse: collapse; background: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 0 0 1px #e2e8f0; }
        th, td { padding: 18px 20px; text-align: left; border-bottom: 1px solid #e2e8f0; }
        th { background-color: #f1f5f9; color: #475569; font-weight: 800; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background-color: #f8fafc; }
        td select { padding: 8px 12px; border-radius: 8px; border: 1px solid #cbd5e1; font-family: 'Nunito', sans-serif; font-weight: 700; color: #334155; background-color: white; cursor: pointer; outline: none; }
        .btn-delete { display: inline-block; color: #ef4444; text-decoration: none; font-weight: 800; font-size: 13px; padding: 8px 16px; border-radius: 8px; background-color: #fee2e2; transition: 0.3s; }
        .btn-delete:hover { background-color: #fca5a5; color: #991b1b; }
        .back-button { margin-top: 20px; }
        .back-button a { text-decoration: none; padding: 14px 28px; background-color: #f1f5f9; color: #475569; border-radius: 12px; font-weight: 800; transition: 0.3s; display: inline-block; }
        .back-button a:hover { background-color: #e2e8f0; color: #1e293b; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header-title">
            <h2>Daftar Reservasi</h2>
        </div>
        
        <div class="filter-section">
            <div class="filter">
                <form action="reservations.php" method="GET">
                    <label for="filter_date">Filter Tanggal:</label>
                    <input type="date" name="filter_date" id="filter_date" value="<?php echo isset($_GET['filter_date']) ? $_GET['filter_date'] : ''; ?>">
                    <button type="submit" class="btn-filter">Terapkan</button>
                    <?php if ($filter_date): ?>
                        <a href="reservations.php" class="btn-clear">Reset</a>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <?php echo $delete_message; ?>

        <!-- BAGIAN 1: RESERVASI AKTIF -->
        <h3 class="category-title active">Reservasi Aktif (Menunggu / Sedang Dilayani)</h3>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Nama Bayi</th>
                        <th>Treatment</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result_active->num_rows > 0) {
                        while ($row = $result_active->fetch_assoc()) {
                            echo "<tr>
                                    <td><strong>{$row['baby_name']}</strong></td>
                                    <td>{$row['treatment_name']}</td>
                                    <td>{$row['appointment_date']}</td>
                                    <td>{$row['appointment_time']}</td>
                                    <td>";
                            if ($_SESSION['role'] == 'midwife') {
                                echo "<form action='update_status.php' method='POST' style='display: inline; margin: 0;'>
                                        <input type='hidden' name='reservation_id' value='{$row['id']}'>
                                        <select name='status' onchange='this.form.submit()'>
                                            <option value='waiting'" . ($row['status'] == 'waiting' ? 'selected' : '') . ">Menunggu</option>
                                            <option value='being serviced'" . ($row['status'] == 'being serviced' ? 'selected' : '') . ">Sedang Dilayani</option>
                                            <option value='completed'>Selesai</option>
                                        </select>
                                      </form>";
                            } else {
                                echo ucfirst($row['status']);
                            }
                            echo "</td>
                                  <td>
                                    <a href='reservations.php?delete_id=" . $row['id'] . "' class='btn-delete' onclick='return confirm(\"Hapus reservasi ini?\")'>Hapus</a>
                                  </td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6' style='text-align: center; color: #64748b;'>Tidak ada reservasi aktif.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <!-- BAGIAN 2: RIWAYAT SELESAI -->
        <h3 class="category-title completed">Riwayat Selesai</h3>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Nama Bayi</th>
                        <th>Treatment</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result_completed->num_rows > 0) {
                        while ($row = $result_completed->fetch_assoc()) {
                            echo "<tr>
                                    <td><strong>{$row['baby_name']}</strong></td>
                                    <td>{$row['treatment_name']}</td>
                                    <td>{$row['appointment_date']}</td>
                                    <td>{$row['appointment_time']}</td>
                                    <td>";
                            if ($_SESSION['role'] == 'midwife') {
                                // Tetap diberikan opsi ubah agar bidan bisa membatalkan status jika salah pencet
                                echo "<form action='update_status.php' method='POST' style='display: inline; margin: 0;'>
                                        <input type='hidden' name='reservation_id' value='{$row['id']}'>
                                        <select name='status' onchange='this.form.submit()'>
                                            <option value='waiting'>Menunggu</option>
                                            <option value='being serviced'>Sedang Dilayani</option>
                                            <option value='completed' selected>Selesai</option>
                                        </select>
                                      </form>";
                            } else {
                                echo ucfirst($row['status']);
                            }
                            echo "</td>
                                  <td>
                                    <a href='reservations.php?delete_id=" . $row['id'] . "' class='btn-delete' onclick='return confirm(\"Hapus riwayat reservasi ini?\")'>Hapus</a>
                                  </td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6' style='text-align: center; color: #64748b;'>Belum ada riwayat reservasi yang selesai.</td></tr>";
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
<?php
$q_active->close();
$q_completed->close();
$mysqli->close();
?>