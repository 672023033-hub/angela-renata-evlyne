<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Tumbas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #d1c4e9;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .register-container {
            background-color: white;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }
        .register-container .logo {
            text-align: center;
            margin-bottom: 20px;
        }
        .register-container .logo img {
            width: 100px;
        }
        .btn-register {
            background-color: #5e35b1;
            color: white;
        }
        .btn-register:hover {
            background-color: #512da8;
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="logo">
            <img src="Logo/logo2.png" alt="Tumbas Logo">
            <h2>TUMBAS</h2>
        </div>

        <?php
        // Koneksi ke database
        $host = 'localhost';
        $user = 'root';
        $password = '';
        $database = 'tumbas';

        $conn = new mysqli($host, $user, $password, $database);

        // Periksa koneksi
        if ($conn->connect_error) {
            die("Koneksi gagal: " . $conn->connect_error);
        }

        // Proses registrasi
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'];
            $email = $_POST['email']; // Capture email
            $password = $_POST['password'];

            // Check if username already exists
            $check_query = "SELECT * FROM users WHERE username = ?";
            $check_stmt = $conn->prepare($check_query);
            $check_stmt->bind_param("s", $username);
            $check_stmt->execute();
            $check_result = $check_stmt->get_result();

            if ($check_result->num_rows > 0) {
                echo "<div class='alert alert-danger'>Username sudah ada! Silakan pilih username lain.</div>";
            } else {
                // Hash password
                $password_hash = password_hash($password, PASSWORD_BCRYPT);

                // Simpan ke database
                $sql = "INSERT INTO users (username, email, password, password_hash) VALUES (?, ?, ?, ?)";
                $stmt = $conn->prepare($sql);
                
                if ($stmt) {
                    $stmt->bind_param("ssss", $username, $email, $password, $password_hash);

                    if ($stmt->execute()) {
                        echo "<div class='alert alert-success'>Registrasi berhasil! Silakan <a href='login.php'>login</a>.</div>";
                    } else {
                        echo "<div class='alert alert-danger'>Terjadi kesalahan: " . $stmt->error . "</div>";
                    }

                    $stmt->close();
                } else {
                    echo "<div class='alert alert-danger'>Terjadi kesalahan saat mempersiapkan pernyataan.</div>";
                }
            }

            $check_stmt->close();
        }

        $conn->close();
        ?>
        <form action="" method="POST">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <div class="mb-3">
                <label for="confirm_password" class="form-label">Konfirmasi Password</label>
                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
            </div>
            <button type="submit" class="btn btn-register w-100">Daftar</button>
        </form>
        <div class="mt-3 text-center">
            <p>Sudah punya akun? <a href="login.php">Login</a></p>
        </div>
    </div>

    <!-- Link Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>