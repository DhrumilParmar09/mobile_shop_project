<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pid = $_POST['pid'];
    $pnm = $_POST['pnm'];
    $pprice = $_POST['pprice'];
    $pimg = $_POST['pimg'];

    if (!isset($_SESSION['wishlist'])) {
        $_SESSION['wishlist'] = [];
    }

    if (!isset($_SESSION['wishlist'][$pid])) {
        $_SESSION['wishlist'][$pid] = [
            'pid' => $pid,
            'pnm' => $pnm,
            'pprice' => $pprice,
            'pimg' => $pimg
        ];
    }
}

header("Location: wishlist.php");
exit;
