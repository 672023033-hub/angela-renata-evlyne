<?php
session_start();
$host = "localhost";
$username = "root";
$password = "";
$db_name = "tumbas";
$conn = new mysqli($host, $username, $password, $db_name);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ensure the user ID is available in the session
if (!isset($_SESSION['id'])) {
    die("User not logged in.");
}

$query = "
    SELECT 
        carts.id AS cart_id, 
        products.id AS product_id, 
        products.name, 
        products.price, 
        carts.quantity, 
        products.image 
    FROM carts
    JOIN products ON carts.id_product = products.id
    WHERE carts.user = ?  
";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $_SESSION['id']); // Bind session user ID
$stmt->execute();
$result = $stmt->get_result();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_quantity'])) {
        $cart_id = intval($_POST['cart_id']);
        $new_quantity = intval($_POST['quantity']);

        if ($new_quantity > 0) {
            $update_query = $conn->prepare("UPDATE carts SET quantity = ? WHERE id = ?");
            $update_query->bind_param("ii", $new_quantity, $cart_id);
            $update_query->execute();

            $_SESSION['message'] = 'Kuantitas produk berhasil diperbarui.';
        } else {
            $_SESSION['message'] = 'Kuantitas tidak boleh kurang dari 1.';
        }

        header('Location: cart.php');
        exit();
    }

    if (isset($_POST['Checkout'])) {
        $cart_id = intval($_POST['cart_id']);
        $delete_query = $conn->prepare("DELETE FROM carts WHERE id = ?");
        $delete_query->bind_param("i", $cart_id);
        $delete_query->execute();

        $_SESSION['message'] = 'Checkout Produk berhasil.';

        header('Location: cart.php');
        exit();
    }

    if (isset($_POST['hapus'])) {
        if (!empty($_POST['selected_items'])) {
            foreach ($_POST['selected_items'] as $cart_id) {
                $cart_id = intval($cart_id); // Ensure it's an integer
                $delete_query = $conn->prepare("DELETE FROM carts WHERE id = ?");
                $delete_query->bind_param("i", $cart_id);
                $delete_query->execute();
            }
            $_SESSION['message'] = 'Produk berhasil dihapus dari keranjang.';
        } else {
            $_SESSION['message'] = 'Tidak ada produk yang dipilih untuk dihapus.';
        }

        header('Location: cart.php');
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="CSS/home.css">
    <link rel="stylesheet" href="CSS/cart.css">
    <style>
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
    </style>
</head>
<body>
<div class="header">
    <div class="container">
        <div class="row align-items-center">
            <a href="home.php" class="col-md-2">
                <img src="Logo/logo.png" class="logo ml-3" alt="Logo">
            </a>
            <div class="col-md-8">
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

<div class="container">
    <h1>Keranjang Belanja</h1>
    <?php if (isset($_SESSION['message'])) : ?>
        <div style="background-color: #4CAF50; color: white; padding: 10px; margin-bottom: 20px;">
            <?= $_SESSION['message']; ?>
        </div>
        <?php unset($_SESSION['message']); ?>
    <?php endif; ?>
    
    <?php if ($result->num_rows > 0) : ?>
        <form method="POST" action="">
            <table class="table">
                <thead>
                    <tr>
                        <th>Gambar</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Kuantitas</th>
                        <th>Subtotal</th>
                        <th>Pilih</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $total_price = 0;
                    while ($cart_item = $result->fetch_assoc()) :
                        $subtotal = $cart_item['price'] * $cart_item['quantity'];
                        $total_price += $subtotal;
                    ?>
                        <tr>
                            <td><img src="<?= htmlspecialchars($cart_item['image']) ?>" alt="<?= htmlspecialchars($cart_item['name']) ?>" class="product-image"></td>
                            <td><?= htmlspecialchars($cart_item['name']) ?></td>
                            <td>Rp<?= number_format($cart_item['price'], 0, ',', '.') ?></td>
                            <td>
                                <input type="number" name="quantity" value="<?= htmlspecialchars($cart_item['quantity']) ?>" min="1" required>
                                <input type="hidden" name="cart_id" value="<?= htmlspecialchars($cart_item['cart_id']) ?>">
                                <button class="btn btn-primary" type="submit" name="update_quantity">Update</button>
                            </td>
                            <td>Rp<?= number_format($subtotal, 0, ',', '.') ?></td>
                            <td>
                                <input type="checkbox" name="selected_items[]" value="<?= htmlspecialchars($cart_item['cart_id']) ?>">
                            </td>
                            <td>
                                <form method="POST" action="">
                                    <input type="hidden" name="cart_id" value="<?= htmlspecialchars($cart_item['cart_id']) ?>">
                                    <button class="btn btn-success" type="submit" name="Checkout">Checkout</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
            <div class="total-price">
                Total Harga: Rp<?= number_format($total_price, 0, ',', '.') ?>
            </div>
            <button class="btn btn-danger" type="submit" name="hapus">Hapus Terpilih</button>
        </form>
    <?php else : ?>
        <p>Keranjang Anda kosong.</p>
    <?php endif; ?>
</div>
</body>
</html>

<?php
$conn->close();
?>