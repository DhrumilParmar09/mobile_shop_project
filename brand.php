<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include("inc/db.php");

// Get brand ID from URL
$brand_id = isset($_GET['brand']) ? intval($_GET['brand']) : 0;

if ($brand_id <= 0) {
    header("Location: shop.php");
    exit;
}

// Fetch brand name
$brandQ = $conn->prepare("SELECT * FROM brand WHERE id = ? AND b_status = 1");
$brandQ->bind_param("i", $brand_id);
$brandQ->execute();
$brandResult = $brandQ->get_result();

if ($brandResult->num_rows === 0) {
    echo "<h2 class='text-center text-danger'>Invalid or disabled brand selected.</h2>";
    exit;
}

$brandData = $brandResult->fetch_assoc();
$brand_name = $brandData['brand'];

// Fetch products of the brand
$productQ = $conn->prepare("SELECT * FROM products WHERE brand_id = ? AND p_status = 1 ORDER BY pid DESC");
$productQ->bind_param("i", $brand_id);
$productQ->execute();
$productResult = $productQ->get_result();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($brand_name); ?> - Brand Products | D-MAROQ</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include("header.php"); ?>

<div class="container my-5">
    <h2 class="text-center mb-4">Products of Brand: <strong><?php echo htmlspecialchars($brand_name); ?></strong></h2>

    <div class="row">
        <?php if ($productResult->num_rows > 0): ?>
            <?php while ($row = $productResult->fetch_assoc()): ?>
                <div class="col-md-3 mb-4">
                    <div class="card h-100">
                        <img src="products_image/<?php echo $row['pimg']; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($row['pnm']); ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($row['pnm']); ?></h5>
                            <p class="card-text">₹<?php echo $row['pprice']; ?></p>
                            <a href="single_page.php?pid=<?php echo $row['pid']; ?>" class="btn btn-primary btn-block">View Product</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12">
                <p class="text-center text-danger">No products found for brand: <?php echo htmlspecialchars($brand_name); ?>.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include("footer.php"); ?>

</body>
</html>
