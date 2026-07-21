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

// Proses jika form disubmit (Metode POST)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $baby_name = $_POST['baby_name'];
    $baby_age = $_POST['baby_age'];
    $phone_number = $_POST['phone_number'];

    $updateQuery = $conn->prepare("UPDATE patients SET baby_name = ?, baby_age = ?, phone_number = ? WHERE id = ?");
    $updateQuery->bind_param("sisi", $baby_name, $baby_age, $phone_number, $id);
    
    if ($updateQuery->execute()) {
        header("Location: patient_list.php?status=edited");
        exit();
    } else {
        $error_message = "Gagal mengupdate data: " . $conn->error;
    }
}

// Ambil data pasien berdasarkan ID (Metode GET)
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = $conn->prepare("SELECT * FROM patients WHERE id = ?");
    $query->bind_param("i", $id);
    $query->execute();
    $result = $query->get_result();
    
    if ($result->num_rows == 1) {
        $patient = $result->fetch_assoc();
    } else {
        die("Data pasien tidak ditemukan!");
    }
} else {
    header("Location: patient_list.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Pasien | Omah Bayi</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style_pasien.css">
    <style>
        .edit-form-container {
            max-width: 500px;
            margin: 0 auto;
            text-align: left;
        }
        .input-group {
            margin-bottom: 20px;
        }
        .input-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 700;
            color: #475569;
        }
        .input-group input {
            width: 100%;
            padding: 14px 16px;
            font-size: 15px;
            font-family: 'Nunito', sans-serif;
            border: 1px solid #cbd5e1;
            border-radius: 12px;
            background-color: #f8fafc;
            outline: none;
            transition: all 0.3s;
            box-sizing: border-box;
        }
        .input-group input:focus {
            border-color: #60B5EF;
            background-color: #ffffff;
            box-shadow: 0 0 0 4px rgba(96, 181, 239, 0.15);
        }
        .btn-submit {
            width: 100%;
            padding: 16px;
            background-color: #60B5EF;
            color: white;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 800;
            font-size: 16px;
            transition: 0.3s;
            margin-top: 10px;
        }
        .btn-submit:hover { background-color: #4ba4e3; }
        .btn-cancel {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #64748b;
            text-decoration: none;
            font-weight: 700;
        }
        .btn-cancel:hover { color: #ef4444; }
    </style>
</head>
<body>
    <div class="container" style="max-width: 600px;">
        <div class="header-title">
            <h2>Edit Data Pasien</h2>
        </div>

        <?php if(isset($error_message)) echo "<div class='alert-error'>$error_message</div>"; ?>

        <div class="edit-form-container">
            <form action="edit_patient.php" method="POST">
                <!-- ID disembunyikan tapi dikirim saat submit -->
                <input type="hidden" name="id" value="<?php echo $patient['id']; ?>">
                
                <div class="input-group">
                    <label for="baby_name">Nama Bayi</label>
                    <input type="text" id="baby_name" name="baby_name" value="<?php echo htmlspecialchars($patient['baby_name']); ?>" required>
                </div>

                <div class="input-group">
                    <label for="baby_age">Usia Bayi (Bulan)</label>
                    <input type="number" id="baby_age" name="baby_age" value="<?php echo htmlspecialchars($patient['baby_age']); ?>" required>
                </div>

                <div class="input-group">
                    <label for="phone_number">No. Whatsapp / Telepon</label>
                    <input type="text" id="phone_number" name="phone_number" value="<?php echo htmlspecialchars($patient['phone_number']); ?>" required>
                </div>

                <button type="submit" class="btn-submit">Simpan Perubahan</button>
                <a href="patient_list.php" class="btn-cancel">Batalkan</a>
            </form>
        </div>
    </div>
</body>
</html>