<?php
session_start();
include("inc/header.php");

$cart_items = $_SESSION['cart'] ?? [];
$total_price = 0;
$total_qty = 0;

if (empty($cart_items)) {
    header("Location: cart.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout - D-MAROQ</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">🧾 Checkout</h2>

    <form action="place_order.php" method="post">
        <div class="row">
            <div class="col-md-6">
                <h4>Customer Details</h4>
                <div class="form-group">
                    <label>Name</label>
                    <input name="name" required class="form-control">
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input name="email" type="email" required class="form-control">
                </div>
                <div class="form-group">
                    <label>Address</label>
                    <textarea name="address" required class="form-control"></textarea>
                </div>
                <div class="form-group">
                    <label>Payment Mode</label>
                    <select name="payment" class="form-control">
                        <option value="cod">Cash on Delivery</option>
                        <option value="online">Online</option>
                    </select>
                </div>
            </div>

            <div class="col-md-6">
                <h4>Order Summary</h4>
                <ul class="list-group">
                    <?php foreach ($cart_items as $item):
                        $subtotal = $item['pprice'] * $item['qty'];
                        $total_price += $subtotal;
                        $total_qty += $item['qty'];
                    ?>
                        <li class="list-group-item d-flex justify-content-between">
                            <?= htmlspecialchars($item['pnm']) ?> (x<?= $item['qty'] ?>)
                            <span>₹<?= number_format($subtotal, 2) ?></span>
                        </li>
                    <?php endforeach; ?>
                    <li class="list-group-item d-flex justify-content-between font-weight-bold">
                        Total (<?= $total_qty ?> items)
                        <span>₹<?= number_format($total_price, 2) ?></span>
                    </li>
                </ul>
                <button type="submit" class="btn btn-success mt-4 btn-block">Place Order</button>
            </div>
        </div>
    </form>
</div>
<?php include("inc/footer.php"); ?>
</body>
</html>
