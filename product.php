<?php
// Koneksi ke database
session_start();
$host = "localhost";
$username = "root";
$password = "";
$db_name = "tumbas";

// Membuat koneksi
$conn = new mysqli($host, $username, $password, $db_name);

// Periksa koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil data produk berdasarkan ID (atau ID default jika tidak ada)
$product_id = $_SESSION['productid']; // Default ID produk
$sql = "SELECT * FROM products WHERE id = $product_id";
$result = $conn->query($sql);

// Periksa apakah produk ditemukan
if ($result->num_rows > 0) {
    $product = $result->fetch_assoc();
} else {
    die("Produk tidak ditemukan.");
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['chatbot'])) {
  header('Location: chatbot.php'); // Redirect to the same page or cart page
  exit();
}

// Handle adding product to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
  $user_id = $_SESSION['id']; // User ID from session
  $quantity = intval($_POST['quantity']);

  // Insert into carts
  $insert_query = $conn->prepare("INSERT INTO carts (user, id_product, quantity) VALUES (?, ?, ?)");
  $insert_query->bind_param("iii", $user_id, $product_id, $quantity);
  
  if ($insert_query->execute()) {
      // Decrease product quantity in products table
      $new_amount = $product['amount_available'] - $quantity;

      // Update the products table
      $update_query = $conn->prepare("UPDATE products SET amount_available = ? WHERE id = ?");
      $update_query->bind_param("ii", $new_amount, $product_id);
      
      if ($update_query->execute()) {
          $_SESSION['message'] = 'Produk berhasil ditambahkan ke keranjang.';
      } else {
          $_SESSION['message'] = 'Gagal memperbarui stok produk.';
      }
  } else {
      $_SESSION['message'] = 'Gagal menambahkan produk ke keranjang.';
  }

  header('Location: cart.php'); // Redirect to the same page or cart page
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail Produk</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
  <link rel="stylesheet" href="CSS/home.css">
  <link rel="stylesheet" href="CSS/profile.css">
  <link rel="stylesheet" href="styles.css">
  <style>
    /* Additional styles for better visibility */
    .quantity {
        display: flex;
        align-items: center;
        margin-top: 10px;
    }
    .quantity input {
        width: 50px;
        text-align: center;
    }
    .quantity-btn {
        width: 30px;
        height: 30px;
        cursor: pointer;
    }
    .header {
        background: var(--primary-color);
        padding: 10px 0;
        align-items: center;
    }
    .input-group {
        position: relative;
    }
    .search-bar {
        padding-right: 50px;
    }
    .search-button {
        position: absolute;
        right: 120px;
        top: 50%;
        color: white;
        transform: translateY(-50%);
        border-radius: 5px;
        padding: 0.1rem 0.75rem;
        transition: background-color 0.3s, transform 0.2s;
        z-index: 10;
        background-color: var(--primary-color);
        border: none;
    }
    .search-button:hover {
        color: black;
        background-color: var(--gray-color);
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

<main class="product-detail">
    <div class="image-section">
        <?php 
          // Use the image column from the database
          $image_src = $product['image']; // Get the image path from the database
          // Check if the image file exists; if not, use a placeholder
          if (!file_exists($image_src) || empty($image_src)) {
              $image_src = 'Produk/holder.png'; 
          }
        ?>
        <img src="<?php echo htmlspecialchars($image_src); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" width="200" height="300">
    </div>
    <div class="info-section">
        <h1><?php echo htmlspecialchars($product['name']); ?></h1>
        <p class="price">Rp<?php echo number_format($product['price'], 0, ',', '.'); ?></p>
        <p class="description"><?php echo htmlspecialchars($product['description']); ?></p>
        <p class="shipping">Pengiriman: <span style="color: green; font-weight: bold;">Gratis Ongkir</span></p>
        <p class="location">Pengiriman Ke <strong>Solo</strong></p>

        <form method="POST" action="">
            <div class="quantity">
                <p>Kuantitas</p>
                <button type="button" class="quantity-btn" onclick="changeQuantity(-1)">-</button>
                <input type="number" id="quantity" name="quantity" value="1" min="1" max="<?php echo htmlspecialchars($product['amount_available']); ?>" readonly>
                <button type="button" class="quantity-btn" onclick="changeQuantity(1)">+</button>
                <p class="stock">Tersedia: <strong><?php echo htmlspecialchars($product['amount_available']); ?> item</strong></p>
            </div>

            <div class="actions">
                <button type="submit" name="add_to_cart" class="add-to-cart">Masukkan Keranjang</button>
                <button type="submit" name="chatbot" class="chatbot">Chat Sekarang</button>
            </div>
        </form>
    </div>
</main>

<script>
    function changeQuantity(change) {
        const quantityInput = document.getElementById('quantity');
        let currentValue = parseInt(quantityInput.value, 10);
        let maxQuantity = parseInt(quantityInput.max, 10); // Get the maximum quantity from the input field
        let newValue = currentValue + change;

        // Ensure the value is within the allowed range
        if (newValue >= 1 && newValue <= maxQuantity) {
            quantityInput.value = newValue;
        }
    }
</script>
</body>
</html>

<?php
$conn->close();
?>