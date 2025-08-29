<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pid = $_POST['pid'];
    $action = $_POST['action'];

    if (isset($_SESSION['cart'][$pid])) {
        if ($action === 'increase') {
            $_SESSION['cart'][$pid]['qty']++;
        } elseif ($action === 'decrease') {
            $_SESSION['cart'][$pid]['qty']--;
            if ($_SESSION['cart'][$pid]['qty'] <= 0) {
                unset($_SESSION['cart'][$pid]);
            }
        }
    }
}
header("Location: cart.php");
exit;
