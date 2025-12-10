<?php
session_start();
$host = "localhost";
$username = "root";
$password = "";
$db_name = "tumbas";
$conn = new mysqli($host, $username, $password, $db_name);

// Check connection
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Handle search functionality
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['search'])) {
    // Sanitize the search input
    $search_input = trim($_POST['search']);
    $_SESSION['search'] = $search_input; // Store in session
    header('Location: home.php');
    exit();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['search'])) {
        // Sanitize the search input
        $search_input = trim($_POST['search']);
        $_SESSION['search'] = $search_input;

        // Redirect to manage.php
        header('Location: manage.php');
        exit();
    }
}
// Fetch store name for the logged-in user
$user_id = $_SESSION['id'];
$vendor_query = $conn->prepare("SELECT store_name FROM users WHERE id = ?");
$vendor_query->bind_param("i", $user_id);
$vendor_query->execute();
$vendor_result = $vendor_query->get_result();

if ($vendor_result->num_rows > 0) {
    $vendor = $vendor_result->fetch_assoc()['store_name'];
} else {
    die("Vendor not found.");
}

// Handle product addition
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_product'])) {
        $name = $_POST['name'];
        $description = $_POST['description'];
        $price = floatval($_POST['price']);
        $discount = floatval($_POST['discount']);
        $amount_available = intval($_POST['amount_available']);
        
        // Image upload handling
        $image = $_FILES['image']['name'];
        $target_dir = "uploads/";
        $target_file = $target_dir . basename($image);
        move_uploaded_file($_FILES['image']['tmp_name'], $target_file);

        // Insert the product with vendor_name
        $insert_query = $conn->prepare("INSERT INTO products (name, price, discount, amount_available, image, vendor, description) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $insert_query->bind_param("sdissss", $name, $price, $discount, $amount_available, $target_file, $vendor, $description);
        $insert_query->execute();
        $_SESSION['message'] = 'Produk berhasil ditambahkan.';
    }

    // Handle product update
if (isset($_POST['update_product'])) {
    $product_id = intval($_POST['product_id']);
    
    // Fetch existing product data
    $existing_query = $conn->prepare("SELECT * FROM products WHERE id = ? AND vendor = ?");
    $existing_query->bind_param("is", $product_id, $vendor);
    $existing_query->execute();
    $existing_result = $existing_query->get_result();
    
    if ($existing_result->num_rows > 0) {
        $existing_product = $existing_result->fetch_assoc();
    } else {
        die("Product not found.");
    }

    // Prepare new values, keeping existing values if fields are empty
    $new_name = !empty($_POST['name']) ? $_POST['name'] : $existing_product['name'];
    $new_description = !empty($_POST['description']) ? $_POST['description'] : $existing_product['description'];
    $new_price = !empty($_POST['price']) ? floatval($_POST['price']) : $existing_product['price'];
    $new_discount = !empty($_POST['discount']) ? floatval($_POST['discount']) : $existing_product['discount'];
    $new_amount_available = !empty($_POST['amount_available']) ? intval($_POST['amount_available']) : $existing_product['amount_available'];

    // Image upload handling (optional, if a new image is uploaded)
    if ($_FILES['image']['name']) {
        $new_image = "uploads/" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $new_image);
    } else {
        $new_image = $existing_product['image']; // Keep the existing image if none is uploaded
    }

    // Update the product
    $update_query = $conn->prepare("UPDATE products SET name = ?, description = ?, price = ?, discount = ?, amount_available = ?, image = ? WHERE id = ? AND vendor = ?");
    $update_query->bind_param("ssidssss", $new_name, $new_description, $new_price, $new_discount, $new_amount_available, $new_image, $product_id, $vendor);
    $update_query->execute();
    $_SESSION['message'] = 'Produk berhasil diperbarui.';
}

    // Handle product deletion
    if (isset($_POST['delete_product'])) {
        $product_id = intval($_POST['product_id']);
        $delete_query = $conn->prepare("DELETE FROM products WHERE id = ? AND vendor = ?");
        $delete_query->bind_param("is", $product_id, $vendor);
        $delete_query->execute();
        $_SESSION['message'] = 'Produk berhasil dihapus.';
    }

    header('Location: manage.php');
    exit();
}

// Fetch products for the logged-in vendor based on store_name
$query = "SELECT * FROM products WHERE vendor = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $vendor);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Produk</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="CSS/home.css">
    <style>
        
        .container{
    padding-right: 0px;
    padding-left: 0px;
        }
        .h2, h2 {
            font-size: 2rem;
            position: relative;
            right: 100px;
        }
        .header {
            background: var(--primary-color);
            padding: 10px 0;
            color: white;
        }
        .message {
            background-color: #4CAF50; 
            color: white; 
            padding: 10px; 
            margin-bottom: 20px;
            position: relative;
            right: 390px;
            width:2000px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid #dddddd;
            text-align: left;
            padding: 8px;
        }
        th {
            background-color: var(--primary-color);
        }
        thead {
            border-color: var(--primary-color);
        }
        .btn-primary {
            background-color: var(--primary-color);
            border-color: #007bff;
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
            <div class="col-md-8 justify-content-center">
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

<div class="container">
    <?php if (isset($_SESSION['message'])) : ?>
        <div style="align-items:center;" class="message align-items-center">
            <?= $_SESSION['message']; ?>
        </div>
        <?php unset($_SESSION['message']); ?>
    <?php endif; ?>
    <br>

    <h2>Tambah Produk</h2>
    <form method="POST" action="" enctype="multipart/form-data">
        <table class="table" style="position:relative;right:100px">
         <tr>
                <td>
                    <input type="file" name="image" accept="image/*" required>
                </td>
                <td>
                <input type="text" name="name" placeholder="Nama Produk" required>
                </td>
                <td>
                <input type="text" name="description" placeholder="Deskripsi" required>
                </td>
                <td>
                <input type="number" name="price" placeholder="Harga" step="0.01" required>
                </td>
                <td>
                <input type="number" name="discount" placeholder="Diskon (%)" step="0.01" required>
                </td>
                <td>
                <input type="number" name="amount_available" placeholder="Jumlah Tersedia" required>
                </td>
            </tr>
            <tr>
                <td>
                <button type="submit" name="add_product" class="btn btn-primary">Tambah Produk</button>
                </td>
            </tr>
        </table>
    </form>
    
    <h2>Edit Produk</h2>
    <form method="POST" action="" enctype="multipart/form-data">
        <table class="table" style="position:relative;right:100px">
         <tr>
                <td>
                    <input type="file" name="image" accept="image/*">
                </td>
                <td>
                <input type="text" name="product_id" placeholder="ID Produk">
                </td>
                <td>
                <input type="text" name="name" placeholder="Nama Produk" >
                </td>
                <td>
                <input type="text" name="description" placeholder="Deskripsi" >
                </td>
                <td>
                <input type="number" name="price" placeholder="Harga" step="0.01" >
                </td>
                <td>
                <input type="number" name="discount" placeholder="Diskon (%)" step="0.01" >
                </td>
                <td>
                <input type="number" name="amount_available" placeholder="Jumlah Tersedia" >
                </td>
        </tr>
        <tr>
                <td>
                <button type="submit" name="update_product" class="btn btn-primary">Edit Produk</button>
                </td>
        </tr>
        </table>
    </form>

    <h2 class="mt-5">Daftar Produk</h2>
    <?php if ($result->num_rows > 0) : ?>
        <table class="table" style="position:relative;right:100px">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Gambar</th>
                    <th>Nama Produk</th>
                    <th>Deskripsi</th>
                    <th>Harga</th>
                    <th>Diskon</th>
                    <th>Jumlah Tersedia</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($product = $result->fetch_assoc()) : ?>
                    <tr>
                        <td><?= htmlspecialchars($product['id']) ?></td>
                        <td><img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="product-image" style="width: 100px;"></td>
                        <td><?= htmlspecialchars($product['name']) ?></td>
                        <td><?= htmlspecialchars($product['description']) ?></td>
                        <td>Rp<?= number_format($product['price'], 0, ',', '.') ?></td>
                        <td><?= htmlspecialchars($product['discount']) ?>%</td>
                        <td><?= htmlspecialchars($product['amount_available']) ?></td>
                        <td>
                            <form method="POST" action="" style="display:inline;">
                                <input type="hidden" name="product_id" value="<?= htmlspecialchars($product['id']) ?>">
                                <button class="btn btn-danger" type="submit" name="delete_product">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else : ?>
        <p>Tidak ada produk yang tersedia.</p>
    <?php endif; ?>
</div>
</body>
</html>

<?php
$conn->close();
?>