<?php
session_start();

if (isset($_POST['productid'])) {
    $_SESSION['productid'] = $_POST['productid'];
    echo "Product ID set in session.";
} else {
    echo "No Product ID provided.";
}
?>