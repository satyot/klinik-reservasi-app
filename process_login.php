<?php
session_start();
$mysqli = new mysqli("localhost", "root", "", "omah_bayi_baby_spa");

if ($mysqli->connect_error) {
    die("Koneksi gagal: " . $mysqli->connect_error);
}

$username = $_POST['username'];
$password = md5($_POST['password']);

// Persiapan query untuk mengecek username dan password
$query = $mysqli->prepare("SELECT id, role FROM users WHERE username = ? AND password = ?");
$query->bind_param("ss", $username, $password);
$query->execute();
$query->store_result();

if ($query->num_rows > 0) {
    $query->bind_result($id, $role);
    $query->fetch();
    
    $_SESSION['user_id'] = $id;
    $_SESSION['role'] = $role;

    // Redirect ke dashboard jika login berhasil
    header("Location: dashboard.php");
} else {
    // Jika login gagal, redirect kembali ke login.php dengan parameter error
    header("Location: login.php?error=invalid");
}
?>
