<?php
// Database connection
session_start();
$host = "localhost";
$username = "root";
$password = "";
$db_name = "tumbas";

// Create connection
$conn = mysqli_connect($host, $username, $password, $db_name);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$userId = $_SESSION['id']; // Ensure userId is set from session

// Handle search functionality
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['search'])) {
    // Sanitize the search input
    $search_input = trim($_POST['search']);
    $_SESSION['search'] = $search_input; // Store in session
    header('Location: home.php');
    exit();
}
// Initialize variables
$gender = ''; // Initialize the gender variable

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the form data
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Fetch the current password hash from the database
    $sql = "SELECT password_hash FROM users WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();

    // Check if the current password matches the stored hash
    if (!password_verify($current_password, $user['password_hash'])) {
        echo "<div class='alert alert-danger'>Password saat ini salah!</div>";
    } else {
        // Check if new password and confirm password match
        if ($new_password !== $confirm_password) {
            echo "<div class='alert alert-danger'>Password baru dan konfirmasi tidak cocok!</div>";
        } else {
            // Hash the new password
            $new_password_hash = password_hash($new_password, PASSWORD_BCRYPT);

            // Update the password in the database
            $sql = "UPDATE users SET password=?, password_hash=? WHERE id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssi", $new_password, $new_password_hash, $userId);

            if ($stmt->execute()) {
                echo "<div class='alert alert-success'>Password berhasil diubah!</div>";
            } else {
                echo "<div class='alert alert-danger'>Terjadi kesalahan saat mengubah password: " . $stmt->error . "</div>";
            }

            $stmt->close();
        }
    }
}

// Fetch user data after potentially updating
$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

$user = $result->fetch_assoc();
$stmt->close();
mysqli_close($conn);

// Initialize gender variable from user data
if (isset($user['gender'])) {
    $gender = $user['gender'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="CSS/home.css">
    <link rel="stylesheet" href="CSS/profile.css">
    <style>
        .btn-primary {
            color: #fff;
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        .w-100{
            width: 250% !important;
        }
        .icon-link{
            position: relative;
            left:370px
        }
    </style>
</head>
<body>
<div class="header">
    <div class="container">
        <div class="row align-items-center">
            <a href="home.php">
                <div class="col-md-2">
                    <img src="Logo/logo.png" class="logo ml-3">
                </div>
            </a>
            <div class="col-md-6 justify-content-center">
                <form class="w-search" method="POST" action="home.php">
                    <div class="input-group w-100">
                        <input class="form-control search-bar" style="border-radius: 5px;" type="search" name="search" placeholder="Cari Barang" aria-label="Search">
                        <button class="search-button" type="submit"><i class="fas fa-search"></i></button>
                    </div>
                </form>
            </div>
            <div class="col-md-1">
                <a href="#" class="icon-link"><i class="fas fa-shopping-cart"></i></a>
            </div>
            <div class="col-md-1">
                <a href="profile.php" class="icon-link"><i class="fas fa-user"></i></a>
            </div>
        </div>
    </div>
</div>
<br>
<div class="container">
    <div class="sidebar">
        <ul>
            <li><a href="manage.php">Toko Saya</a></li>
            <li><a href="profile.php">Profil Saya</a></li>
            <li><a href="#">Bank & Kartu</a></li>
            <li><a href="password.php">Ubah Password</a></li>
            <li><a href="logout.php">Log Out</a></li>
        </ul>
    </div>

    <div class="content">
        <h1>Ganti Password</h1>

        <form action="password.php" method="POST">
            <div class="form-group">
                <label for="current_password">Current Password</label>
                <input type="password" id="current_password" name="current_password" required>
            </div>
            <div class="form-group">
                <label for="new_password">New Password</label>
                <input type="password" id="new_password" name="new_password" required>
            </div>
            <div class="form-group">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" required>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>
</div>
</body>
</html>