<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'tumbas'); // Replace with your database credentials

$_SESSION['id'] = 1; // Store user ID in session
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$message = ''; // Variable to hold login messages

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];

    // Check user in the database
    $query = "SELECT * FROM users WHERE username = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // Verify password
        if (password_verify($password, $user['password_hash'])) {
            $_SESSION['username'] = $user['username'];
            $_SESSION['id'] = $user['id']; // Store user ID in session
            header("Location: home.php"); // Redirect to home page on successful login
            exit();
        } else {
            $message = "Password salah! Coba lagi.";
        }
    } else {
        $message = "Username tidak ditemukan! Coba lagi.";
    }
    
    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Tumbas</title>
    <!-- Link Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #d1c4e9;
            font-family: Arial, sans-serif;
        }
        .login-container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .login-card {
            background-color: white;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
            display: flex;
            width: 900px;
        }
        .login-card .logo {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }
        .login-card .logo img {
            width: 100px;
        }
        .login-card .form-section {
            flex: 1;
        }
        .btn-login {
            background-color: #5e35b1;
            color: white;
        }
        .btn-login:hover {
            background-color: #512da8;
        }
        .social-icons img {
            width: 32px;
            margin: 0 5px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <!-- Logo Section -->
            <div class="logo">
                <img src="logo/logo.png" alt="Tumbas Logo" style="width: 200px; height: auto;">
            </div>

            <!-- Form Section -->
            <div class="form-section">
                <h3 class="text-center">LOG IN</h3>
                <?php if ($message): ?>
                    <div class="alert alert-danger text-center"><?php echo $message; ?></div>
                <?php endif; ?>
                <form action="" method="POST">
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username" placeholder="Username" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                    </div>
                    <button type="submit" class="btn btn-login w-100">LOG IN</button>
                </form>
                <div class="mt-3 text-center">
                    <a href="#" class="text-decoration-none">Lupa Password?</a>
                    <p>Baru di Tumbas? <a href="register.php" class="text-decoration-none">Daftar</a>.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Link Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>