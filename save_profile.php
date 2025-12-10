<?php
// Database connection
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

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the form data
    $userId = 3; // Replace with the actual user ID from session or other source
    $username = $_POST['username'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $store_name = $_POST['store_name'];
    $gender = $_POST['gender'];
    $birth_date = $_POST['birth_date'];

    // Handle file upload
    $profile_picture = null;
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['profile_picture']['tmp_name'];
        $fileName = $_FILES['profile_picture']['name'];
        $fileSize = $_FILES['profile_picture']['size'];
        $fileType = $_FILES['profile_picture']['type'];
        
        $uploadFileDir = './uploads/';
        $newFileName = uniqid() . '-' . $fileName; // create a unique file name
        $dest_path = $uploadFileDir . $newFileName;
        
        // Check file size (1MB limit)
        if ($fileSize > 1048576) {
            die('File size exceeds 1MB limit.');
        }

        // Move the file to the uploads directory
        if (move_uploaded_file($fileTmpPath, $dest_path)) {
            $profile_picture = $newFileName;
        } else {
            die('There was an error moving the uploaded file.');
        }
    }

    // Prepare the SQL update statement
    $sql = "UPDATE users SET username=?, name=?, email=?, phone=?, store_name=?, gender=?, birth_date=?, profile_picture=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssissi", $username, $name, $email, $phone, $store_name, $gender, $birth_date, $profile_picture, $userId);
    
    // Execute the statement
    if ($stmt->execute()) {
        echo "Profile updated successfully.";
    } else {
        echo "Error updating profile: " . mysqli_error($conn);
    }

    // Close the statement and connection
    $stmt->close();
}

// Close the database connection
mysqli_close($conn);

// Redirect back to the profile page (optional)
header("Location: profile.php");
exit();
?>