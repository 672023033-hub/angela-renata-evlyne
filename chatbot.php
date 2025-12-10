<?php
session_start(); // Start the session

// Database connection
$conn = new mysqli('localhost', 'root', '', 'tumbas');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$productId = isset($_SESSION['productid']) ? $_SESSION['productid'] : null; 
$userId = isset($_SESSION['id']) ? $_SESSION['id'] : null; 

// Initialize variables
$productImage = '';
$vendorName = ''; 

if ($productId) {
    // Fetch the product details directly
    $sql = "SELECT * FROM products WHERE id = ?";
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("i", $productId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $foundProduct = $result->fetch_assoc(); 
        $productImage = $foundProduct['image']; 
        $vendorName = $foundProduct['vendor']; 
    } else {
        die("Product not found for ID: " . $productId);
    }
    $stmt->close(); 
}

// Handle AJAX request
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $userMessage = strtolower($data['message']);

    // Determine the response type based on user input
    $responseType = '';
    if (stripos($userMessage, 'gambar') !== false) {
        $responseType = 'image';
    } elseif (stripos($userMessage, 'stok') !== false) {
        $responseType = 'stock';
    } elseif (stripos($userMessage, 'harga') !== false) {
        $responseType = 'price';
    } elseif (stripos($userMessage, 'deskripsi') !== false) {
        $responseType = 'description';
    } else {
        $responseType = 'general';
    }

    // Check if the product exists
    if (isset($foundProduct)) {
        switch ($responseType) {
            case 'image':
                $botResponse = $foundProduct['image'];
                break;
            case 'stock':
                $botResponse = "Stok produk {$foundProduct['name']}: {$foundProduct['amount_available']} unit.";
                break;
            case 'price':
                $discountedPrice = $foundProduct['price'] - ($foundProduct['price'] * ($foundProduct['discount'] / 100));
                $botResponse = "Harga produk {$foundProduct['name']}: Rp" . number_format($discountedPrice, 0, ',', '.') . ". Diskon: {$foundProduct['discount']}%.";
                break;
            case 'description':
                $botResponse = "Deskripsi produk {$foundProduct['name']}: {$foundProduct['description']}.";
                break;
            default:
                $discountedPrice = $foundProduct['price'] - ($foundProduct['price'] * ($foundProduct['discount'] / 100));
                $botResponse = "Produk: {$foundProduct['name']}\nDeskripsi: {$foundProduct['description']}\nHarga: Rp" . number_format($discountedPrice, 0, ',', '.') . "\nDiskon: {$foundProduct['discount']}%\nStok: {$foundProduct['amount_available']} unit.";
                break;
        }
    } else {
        $botResponse = "Maaf, saya tidak mengerti pertanyaan Anda atau produk tidak ditemukan.";
    }
    error_log("User ID: " . $userId . " Product ID: " . $productId);
    // Insert user message and bot response into messages table
    if ($userId !== null) {
        $stmt = $conn->prepare("INSERT INTO messages (user_id, item_id, user_message, bot_response) VALUES (?, ?, ?, ?)");
        if ($stmt === false) {
            die("Prepare failed: " . $conn->error);
        }

        $stmt->bind_param("iiss", $userId, $productId, $userMessage, $botResponse);
        $stmt->execute();
        $stmt->close();
    }

    echo json_encode(['response' => $botResponse]);
    $conn->close();
    exit; // End the script after handling AJAX request
}

// Fetch messages from the database for display on page load
$messages = [];
if ($userId !== null) {
    $sql = "SELECT user_message, bot_response FROM messages WHERE user_id = ? AND item_id = ? ORDER BY id ASC"; 
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $userId, $productId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $messages[] = $row;
        }
    }
    $stmt->close(); 
}
$conn->close(); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chatbot UI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="CSS/home.css" rel="stylesheet">
    <style>
        html, body {
            height: 100%; 
            margin: 0; 
        }

        .container-fluid {
            height: 100vh; 
        }

        img{
            height: 100px;
            width: 200px;
        }

        body {
            background-color: #F5F5F5;
        }

        .sidebar {
            background-color: var(--primary-color);
            height: 100vh; 
            color: white;
            overflow-y: auto; 
        }

        .chat-header {
            background-color: var(--primary-color);
            color: white;
            padding: 10px;
        }

        .chat-body {
            flex: 1;
            padding: 15px;
            overflow-y: auto;
            background-color: white;
            border-radius: 8px;
        }

        .messages div {
            padding: 10px;
            border-radius: 8px;
        }

        .user {
            background-color: #d1f7d6;
            align-self: flex-end;
        }

        .bot {
            background-color: #f1f1f1;
            align-self: flex-start;
        }

        .bot img {
            max-width: 100%;
            border-radius: 8px;
            margin-top: 5px;
        }

        .input {
            display: flex;
            gap: 10px;
            padding: 10px;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="chat-header d-flex justify-content-between align-items-center">
            <h6 class="mb-0"><?php echo htmlspecialchars($vendorName); ?></h6> 
        </div>
        <div class="chat-body messages" id="chatMessages">
            <?php foreach ($messages as $message): ?>
                <div class="user"><?php echo htmlspecialchars($message['user_message']); ?></div>
                <div class="bot"><?php echo htmlspecialchars($message['bot_response']); ?></div>
            <?php endforeach; ?>
            <div class="bot">Halo, ada yang bisa saya bantu?</div>
        </div>
        <div class="input">
            <input type="text" id="userInput" class="form-control" placeholder="Ketik pesan...">
            <button class="btn btn-primary" onclick="sendMessage()">Kirim</button>
        </div>
    </div>

    <script>
        async function sendMessage() {
            const userMessage = document.getElementById('userInput').value;
            if (userMessage.trim() === "") return;

            const chatMessages = document.getElementById('chatMessages');
            const userDiv = document.createElement('div');
            userDiv.classList.add('user');
            userDiv.textContent = userMessage;
            chatMessages.appendChild(userDiv);

            try {
                const response = await fetch('', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ message: userMessage })
                });
                if (!response.ok) throw new Error('Network response was not ok');

                const data = await response.json();
                const botDiv = document.createElement('div');
                botDiv.classList.add('bot');

                // Check if the response is an image URL
                if (/\.(jpeg|jpg|gif|png)$/i.test(data.response)) {
                    const img = document.createElement('img');
                    img.src = data.response;
                    botDiv.appendChild(img);
                } else {
                    botDiv.textContent = data.response;
                }

                chatMessages.appendChild(botDiv);
                chatMessages.scrollTop = chatMessages.scrollHeight;
                document.getElementById('userInput').value = '';
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan, silakan coba lagi.');
            }
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>