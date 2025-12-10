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

// Initialize variables
$gender = ''; // Initialize the gender variable

// Handle search functionality
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['search'])) {
    // Sanitize the search input
    $search_input = trim($_POST['search']);
    $_SESSION['search'] = $search_input; // Store in session
    header('Location: home.php');
    exit();
}
// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the form data
    $username = $_POST['username'];
    $nama = $_POST['name']; // Ensure this matches the input name
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $store_name = $_POST['store_name'];

    // Capture the gender input into a variable
    $gender = isset($_POST['gender']) ? (string)$_POST['gender'] : 'Pria'; // Ensure gender is a string
    $birth_date = $_POST['birth_date'];

    // Handle file upload
    $profile_picture = null;
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['profile_picture']['tmp_name'];
        $fileName = $_FILES['profile_picture']['name'];
        $fileSize = $_FILES['profile_picture']['size'];

        $uploadFileDir = './uploads/';
        $newFileName = uniqid() . '-' . basename($fileName);
        $dest_path = $uploadFileDir . $newFileName;

        // Check file size (1MB limit)
        if ($fileSize > 1048576) {
            die('File size exceeds 1MB limit.');
        }

        
            // Prepend 'uploads/' to the profile picture path for database storage
            $profile_picture = 'uploads/' . $newFileName; // Update this line
        
    }

    // Prepare the SQL update statement
    $userId = $_SESSION['id']; // Ensure userId is set from session
    $sql = "UPDATE users SET username=?, nama=?, email=?, phone=?, store_name=?, gender=?, birth_date=?, profile_picture=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssissi", $username, $nama, $email, $phone, $store_name, $gender, $birth_date, $profile_picture, $userId);

    // Execute the statement
    if (!$stmt->execute()) {
        die("Update failed: " . $stmt->error);
    }

    // Close the statement
    $stmt->close();
}

// Fetch user data after potentially updating
$sql = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $_SESSION['id']);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

// Initialize gender variable from user data
if (isset($user['gender'])) {
    $gender = $user['gender'];
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the form data
    $username = $_POST['username'];
    $nama = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $new_store_name = $_POST['store_name'];
    $birth_date = $_POST['birth_date'];

    // Capture the gender input into a variable
    $gender = isset($_POST['gender']) ? (string)$_POST['gender'] : 'Pria';

    // Handle file upload
    $profile_picture = null;
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['profile_picture']['tmp_name'];
        $fileName = $_FILES['profile_picture']['name'];
        $fileSize = $_FILES['profile_picture']['size'];

        $uploadFileDir = './uploads/';
        $newFileName = uniqid() . '-' . basename($fileName);
        $dest_path = $uploadFileDir . $newFileName;

        // Check file size (1MB limit)
        if ($fileSize > 1048576) {
            die('File size exceeds 1MB limit.');
        }

        // Move the file to the uploads directory
        if (!move_uploaded_file($fileTmpPath, $dest_path)) {
            die('There was an error moving the uploaded file.');
        } else {
            $profile_picture = 'uploads/' . $newFileName; // Update this line
        }
    }

    // Fetch the current store name for comparison
    $current_store_name = $user['store_name'];

    // Prepare the SQL update statement for the user
    $userId = $_SESSION['id'];
    $sql = "UPDATE users SET username=?, nama=?, email=?, phone=?, store_name=?, gender=?, birth_date=?, profile_picture=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssissi", $username, $nama, $email, $phone, $new_store_name, $gender, $birth_date, $profile_picture, $userId);

    // Execute the statement
    if (!$stmt->execute()) {
        die("Update failed: " . $stmt->error);
    }

    // Check if the store name has changed
    if ($current_store_name !== $new_store_name) {
        // Update vendor column in products table
        $sql = "UPDATE products SET vendor=? WHERE vendor=?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $new_store_name, $current_store_name);
        
        if (!$stmt->execute()) {
            die("Failed to update vendor in products: " . $stmt->error);
        }
    }

    // Close the statement
    $stmt->close();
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
        .img{    
        border-radius: 500px;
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
                <a href="cart.php" class="icon-link"><i class="fas fa-shopping-cart"></i></a>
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
        <h1>Profil Saya</h1>
        <p>Kelola informasi profil Anda untuk mengontrol, melindungi, dan mengamankan akun.</p>

        <form action="profile.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <div class="image-section">
                    <?php 
                        $image_src = $user['profile_picture'];
                        if (!file_exists($image_src)) {
                            $image_src = 'Produk/holder.png'; 
                        }
                    ?>
                    <img style="width:150px;height:200px;border-radius:500px;" src="<?php echo htmlspecialchars($image_src); ?>" alt="<?php echo htmlspecialchars($user['nama']); ?>" >
                </div>
                <label for="profile_picture">Foto Profil</label>
                <input type="file" id="profile_picture" name="profile_picture" accept="image/jpeg, image/png">
                <div class="upload-note">Ukuran gambar maksimal 1 MB. Format: JPEG, PNG.</div>
            </div>
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>
            </div>
            <div class="form-group">
                <label for="name">Nama</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($user['nama']); ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
            </div>
            <div class="form-group">
                <label for="phone">Nomor Telepon</label>
                <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
            </div>
            <div class="form-group">
                <label for="store_name">Nama Toko</label>
                <input type="text" id="store_name" name="store_name" value="<?php echo htmlspecialchars($user['store_name']); ?>">
            </div>
            <div class="form-group">
                <label>Jenis Kelamin</label>
                <div class="gender-options">
                    <label><input type="radio" name="gender" value="Pria" <?php echo ($gender == 'Pria') ? 'checked' : ''; ?>> Pria</label>
                    <label><input type="radio" name="gender" value="Wanita" <?php echo ($gender == 'Wanita') ? 'checked' : ''; ?>> Wanita</label>
                    <label><input type="radio" name="gender" value="Lainnya" <?php echo ($gender == 'Lainnya') ? 'checked' : ''; ?>> Lainnya</label>
                </div>
            </div>
            <div class="form-group">
                <label for="birth_date">Tanggal Lahir</label>
                <input type="date" id="birth_date" name="birth_date" value="<?php echo htmlspecialchars($user['birth_date']); ?>">
            </div>
            <button type="submit">Simpan</button>
        </form>
    </div>
</div>
</body>
</html>