<?php
session_start();
include("inc/header.php");
include("inc/db.php");

$cart_items = $_SESSION['cart'] ?? [];
$total_price = 0;
$total_qty = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shopping Cart - D-MAROQ</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom Styles -->
    <style>
        .qty-btn {
            padding: 4px 10px;
            font-size: 16px;
            background: #f8f9fa;
            border: 1px solid #ced4da;
            border-radius: 4px;
            transition: background-color 0.2s ease;
        }
        .qty-btn:hover {
            background-color: #e2e6ea;
        }
        .qty-display {
            width: 40px;
            display: inline-block;
            text-align: center;
            font-weight: bold;
            font-size: 16px;
        }
        .cart-table th, .cart-table td {
            vertical-align: middle;
        }
    </style>
</head>
<body>

<div class="container mt-5 mb-5">
    <h2 class="text-center mb-4">🛒 Your Shopping Cart</h2>

    <?php if (!empty($cart_items)): ?>
        <div class="table-responsive">
            <table class="table table-bordered cart-table text-center align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Product</th>
                        <th>Image</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                        <th>Remove</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart_items as $item): 
                        $subtotal = $item['pprice'] * $item['qty'];
                        $total_price += $subtotal;
                        $total_qty += $item['qty'];
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($item['pnm']) ?></td>
                        <td><img src="products_image/<?= htmlspecialchars($item['pimg']) ?>" width="60" alt="<?= htmlspecialchars($item['pnm']) ?>"></td>
                        <td>₹<?= number_format($item['pprice'], 2) ?></td>
                        <td>
                            <form action="update_qty.php" method="post" class="d-flex justify-content-center align-items-center gap-2">
                                <input type="hidden" name="pid" value="<?= $item['pid'] ?>">
                                <button type="submit" class="qty-btn" name="action" value="decrease">−</button>
                                <span class="qty-display"><?= $item['qty'] ?></span>
                                <button type="submit" class="qty-btn" name="action" value="increase">+</button>
                            </form>
                        </td>
                        <td>₹<?= number_format($subtotal, 2) ?></td>
                        <td>
                            <form action="remove_from_cart.php" method="post">
                                <input type="hidden" name="pid" value="<?= $item['pid'] ?>">
                                <button type="submit" class="btn btn-sm btn-danger" title="Remove from cart">✕</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <tr class="table-light fw-bold">
                        <td colspan="4" class="text-end">Total (<?= $total_qty ?> items):</td>
                        <td colspan="2">₹<?= number_format($total_price, 2) ?></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between mt-4">
            <a href="clear_cart.php" class="btn btn-outline-danger"><i class="bi bi-trash"></i> Clear Cart</a>
            <a href="checkout.php" class="btn btn-success">Proceed to Checkout</a>
        </div>
    <?php else: ?>
        <div class="alert alert-info text-center mt-4">
            Your cart is currently empty.
        </div>
    <?php endif; ?>
</div>

<?php include("inc/footer.php"); ?>

<!-- Bootstrap 5 JS (Optional for dropdowns, modals, etc.) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
