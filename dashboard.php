<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Koneksi ke database
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "omah_bayi_baby_spa";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$tanggalHariIni = date('Y-m-d');

// 1. Query Jumlah Pasien Keseluruhan
$jumlahPasienQuery = "SELECT COUNT(*) as total_pasien FROM patients";
$jumlahPasienResult = $conn->query($jumlahPasienQuery);
$jumlahPasien = $jumlahPasienResult->fetch_assoc()['total_pasien'];

// 2. Query Jumlah Reservasi Hari Ini
$jumlahReservasiQuery = "SELECT COUNT(*) as total_reservasi FROM reservations WHERE appointment_date = '$tanggalHariIni'";
$jumlahReservasiResult = $conn->query($jumlahReservasiQuery);
$jumlahReservasi = $jumlahReservasiResult->fetch_assoc()['total_reservasi'];

// 3. Query Total Pendapatan Hari Ini
$pendapatanQuery = "SELECT total_revenue FROM daily_revenue WHERE date = '$tanggalHariIni'";
$pendapatanResult = $conn->query($pendapatanQuery);
$pendapatanHariIni = 0;
if ($pendapatanResult->num_rows > 0) {
    $pendapatanHariIni = $pendapatanResult->fetch_assoc()['total_revenue'];
}

// 4. Query Antrean Mini (Menunggu hari ini)
$antreanQuery = "SELECT patients.baby_name, treatments.treatment_name, reservations.appointment_time 
                 FROM reservations 
                 JOIN patients ON reservations.patient_id = patients.id
                 JOIN treatments ON reservations.treatment_id = treatments.id
                 WHERE reservations.appointment_date = '$tanggalHariIni' AND reservations.status = 'waiting'
                 ORDER BY reservations.appointment_time ASC LIMIT 5";
$antreanResult = $conn->query($antreanQuery);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Omah Bayi Baby Spa</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style_dashboard.css">
</head>
<body>

<div class="dashboard-container">
    <div class="dashboard-header">
        <h1>Selamat Datang, Bidan! 👋</h1>
        <p>Berikut adalah ringkasan operasional Omah Bayi Baby Spa hari ini.</p>
    </div>

    <!-- Tiga Kartu Metrik -->
    <div class="info-cards">
        <div class="card card-blue">
            <div class="card-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                </svg>
            </div>
            <div class="card-info">
                <h3>Total Pasien</h3>
                <p><?php echo $jumlahPasien; ?></p>
            </div>
        </div>
        
        <div class="card card-green">
            <div class="card-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line>
                </svg>
            </div>
            <div class="card-info">
                <h3>Reservasi Hari Ini</h3>
                <p><?php echo $jumlahReservasi; ?></p>
            </div>
        </div>

        <div class="card card-purple">
            <div class="card-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                </svg>
            </div>
            <div class="card-info">
                <h3>Pendapatan Hari Ini</h3>
                <p>Rp <?php echo number_format($pendapatanHariIni, 0, ',', '.'); ?></p>
            </div>
        </div>
    </div>

    <!-- Tabel Mini Antrean -->
    <div class="mini-queue">
        <h3>Antrean Mendatang Hari Ini</h3>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Jam</th>
                        <th>Nama Bayi</th>
                        <th>Treatment</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($antreanResult->num_rows > 0) {
                        while ($row = $antreanResult->fetch_assoc()) {
                            echo "<tr>
                                    <td><span class='badge-time'>{$row['appointment_time']}</span></td>
                                    <td><strong>{$row['baby_name']}</strong></td>
                                    <td>{$row['treatment_name']}</td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='3' style='text-align: center; color: #64748b;'>Tidak ada antrean menunggu saat ini.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Tombol Navigasi Bawah -->
    <div class="actions">
        <a href="reservations.php" class="btn btn-primary">Kelola Reservasi</a>
        <a href="patient_list.php" class="btn btn-secondary">Database Pasien</a>
        <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>
</div>

</body>
</html>
<?php $conn->close(); ?>