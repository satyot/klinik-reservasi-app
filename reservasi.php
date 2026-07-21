<?php
// Koneksi ke database
$mysqli = new mysqli("localhost", "root", "", "omah_bayi_baby_spa");

if ($mysqli->connect_error) {
    die("Koneksi gagal: " . $mysqli->connect_error);
}

// Ambil data dari form
$baby_name = $_POST['baby_name'];
$baby_age = $_POST['baby_age'];
$phone_number = $_POST['phone_number'];
$treatment_id = $_POST['treatment'];
$appointment_date = $_POST['appointment_date'];
$appointment_time = $_POST['appointment_time'];

// Cek apakah pasien sudah ada di database
$check_patient = $mysqli->prepare("SELECT id FROM patients WHERE phone_number = ?");
$check_patient->bind_param("s", $phone_number);
$check_patient->execute();
$check_patient->store_result();

if ($check_patient->num_rows > 0) {
    // Jika pasien sudah ada, ambil ID pasien
    $check_patient->bind_result($patient_id);
    $check_patient->fetch();
} else {
    // Jika pasien belum ada, tambahkan ke database
    $insert_patient = $mysqli->prepare("INSERT INTO patients (baby_name, baby_age, phone_number) VALUES (?, ?, ?)");
    $insert_patient->bind_param("sis", $baby_name, $baby_age, $phone_number);
    $insert_patient->execute();
    $patient_id = $insert_patient->insert_id;
}

// Tambahkan reservasi baru
$insert_reservation = $mysqli->prepare("INSERT INTO reservations (patient_id, treatment_id, appointment_date, appointment_time) VALUES (?, ?, ?, ?)");
$insert_reservation->bind_param("iiss", $patient_id, $treatment_id, $appointment_date, $appointment_time);
$insert_reservation->execute();

if ($insert_reservation) {
    // Redirect ke halaman landing setelah berhasil
    header("Location: confirmation.php");
    exit(); // Pastikan script berhenti setelah header
} else {
    echo "Terjadi kesalahan: " . $mysqli->error;
}

$mysqli->close();
?>
