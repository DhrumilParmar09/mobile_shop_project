<?php
session_start();
include("inc/db.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $address = $_POST['address'] ?? '';
    $payment = $_POST['payment'] ?? 'cod';
    $cart = $_SESSION['cart'] ?? [];

    if (empty($cart)) {
        header("Location: cart.php");
        exit;
    }

    // Save to DB (simplified for demo)
    $order_time = time();
    $total = 0;
    foreach ($cart as $item) {
        $total += $item['pprice'] * $item['qty'];
        // You can INSERT each item into order_items table here
    }

    // Example: insert order summary
    mysqli_query($conn, "INSERT INTO orders (name, email, address, total, payment, order_time) 
        VALUES ('$name', '$email', '$address', '$total', '$payment', '$order_time')");

    // Clear cart
    unset($_SESSION['cart']);

    echo "<h2>🎉 Order Placed Successfully!</h2>";
    echo "<p>Thank you, <strong>$name</strong>. We will contact you shortly.</p>";
    echo '<a href="shop.php">🔙 Back to Shop</a>';
}
?>
