<?php
session_start();
if ($_SESSION['role'] != 'midwife') {
    header("Location: login.php");
    exit();
}

$mysqli = new mysqli("localhost", "root", "", "omah_bayi_baby_spa");

if ($mysqli->connect_error) {
    die("Koneksi gagal: " . $mysqli->connect_error);
}

$reservation_id = $_POST['reservation_id'];
$status = $_POST['status'];

// Update status reservasi
$query = $mysqli->prepare("UPDATE reservations SET status = ? WHERE id = ?");
$query->bind_param("si", $status, $reservation_id);
$query->execute();

// Jika status diubah menjadi "completed", tambahkan pendapatan ke tabel daily_revenue
if ($status == 'completed') {
    // Dapatkan harga treatment dari reservasi
    $query = $mysqli->prepare("SELECT treatments.price, reservations.appointment_date 
                               FROM reservations 
                               JOIN treatments ON reservations.treatment_id = treatments.id 
                               WHERE reservations.id = ?");
    $query->bind_param("i", $reservation_id);
    $query->execute();
    $result = $query->get_result();
    
    if ($row = $result->fetch_assoc()) {
        $treatment_price = $row['price'];
        $appointment_date = $row['appointment_date'];

        // Cek apakah sudah ada catatan pendapatan untuk hari ini
        $query = $mysqli->prepare("SELECT id FROM daily_revenue WHERE date = ?");
        $query->bind_param("s", $appointment_date);
        $query->execute();
        $result = $query->get_result();

        if ($result->num_rows > 0) {
            // Jika sudah ada catatan, update total pendapatan
            $query = $mysqli->prepare("UPDATE daily_revenue SET total_revenue = total_revenue + ? WHERE date = ?");
            $query->bind_param("ds", $treatment_price, $appointment_date);
        } else {
            // Jika belum ada, buat catatan baru
            $query = $mysqli->prepare("INSERT INTO daily_revenue (date, total_revenue) VALUES (?, ?)");
            $query->bind_param("sd", $appointment_date, $treatment_price);
        }
        $query->execute();
    }
}

// Redirect kembali ke halaman daftar reservasi, bukan ke dashboard
header("Location: reservations.php");
exit();
?>
