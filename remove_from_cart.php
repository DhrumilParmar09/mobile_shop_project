<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pid = $_POST['pid'];
    unset($_SESSION['cart'][$pid]);
}

header("Location: cart.php");
exit;
