<?php
session_start();
if (isset($_POST['pid'])) {
    $pid = $_POST['pid'];
    if (isset($_SESSION['wishlist'][$pid])) {
        unset($_SESSION['wishlist'][$pid]);
    }
}
header("Location: wishlist.php");
exit;

