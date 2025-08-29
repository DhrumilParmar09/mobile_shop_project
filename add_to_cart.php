<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pid = $_POST['pid'];
    $pnm = $_POST['pnm'];
    $pprice = $_POST['pprice'];
    $pimg = $_POST['pimg'];
    $qty = isset($_POST['qty']) ? max(1, (int) $_POST['qty']) : 1;

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$pid])) {
        $_SESSION['cart'][$pid]['qty'] += $qty;
    } else {
        $_SESSION['cart'][$pid] = [
            'pid' => $pid,
            'pnm' => $pnm,
            'pprice' => $pprice,
            'pimg' => $pimg,
            'qty' => $qty
        ];
    }

    header("Location: cart.php");
    exit();
} else {
    echo "Invalid request.";
}
