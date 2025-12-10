<?php
session_start();
$servername = "localhost";
$username = "root"; 
$password = ""; 
$dbname = "tumbas";
// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle search functionality
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['search'])) {
    $search_input = trim($_POST['search']);
    $_SESSION['search'] = $search_input; // Store in session
    header('Location: home.php');
    exit();
}

// Prepare the SQL statement
$sql = "SELECT * FROM products";
if (isset($_SESSION['search']) && !empty($_SESSION['search'])) {
    $search_term = $conn->real_escape_string($_SESSION['search']);
    $sql .= " WHERE name LIKE '%$search_term%' OR description LIKE '%$search_term%'";
    unset($_SESSION['search']);
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Shop</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="CSS/home.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    function setProductId(productId) {
        $.post('set_product_id.php', { productid: productId }, function(response) {
            window.location.href = 'product.php?id=' + productId;
        });
    }
    </script>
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
<br>
<div class="container">
    <div class="row">
        <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
                <div class="col-md-3 mb-2">
                    <a href="#" class="card-link" onclick="setProductId(<?php echo $row['id']; ?>);">
                        <div class="card">
                            <?php 
                                $image_src = $row['image'];
                                if (!file_exists($image_src) || empty($image_src)) {
                                    $image_src = 'Produk/holder.png'; 
                                }
                            ?>
                            <img src="<?php echo htmlspecialchars($image_src); ?>" style="height:250px;width:250px" class="card-img-top" alt="<?php echo htmlspecialchars($row['name']); ?>">
                            <?php if ($row['discount'] > 0): ?>
                                <div class="discount-badge">-<?php echo $row['discount']; ?>%</div>
                            <?php endif; ?>
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($row['name']); ?></h5>
                                <p class="card-text">
                                    <i class="fa-solid fa-rupiah-sign"></i> 
                                    <?php echo "Rp.".number_format($row['price'], 0, ',', '.'); ?>
                                </p>
                                <p class="card-text"><?php echo htmlspecialchars($row['description']); ?></p>
                            </div>  
                        </div>
                    </a>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No products found</p>
        <?php endif; ?>
    </div>
</div>

<?php $conn->close(); ?>
</body>
</html>

<?php