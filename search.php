<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include("inc/db.php");

$search_term = $_GET['query'] ?? '';
$brand_name = $_GET['brand'] ?? '';

$search_term = trim($search_term);
$brand_name = trim($brand_name);

if (empty($search_term) && empty($brand_name)) {
    header("Location: shop.php");
    exit;
}

// Build SQL
$sql = "SELECT * FROM products WHERE p_status = 1";
$params = [];
$types = "";

// Add brand filter if provided
if (!empty($brand_name)) {
    $sql .= " AND brand_id IN (SELECT id FROM brand WHERE brand LIKE ?)";
    $params[] = "%$brand_name%";
    $types .= "s";
}

// Add search term filter (product name or short description)
if (!empty($search_term)) {
    $sql .= " AND (pnm LIKE ? OR p_short_desc LIKE ?)";
    $params[] = "%$search_term%";
    $params[] = "%$search_term%";
    $types .= "ss";
}

$sql .= " ORDER BY pid DESC";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search Results - D-MAROQ</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include("inc/header.php"); ?>

<div class="container my-5">
    <h3 class="mb-4 text-center">
        Search Results for "<?php echo htmlspecialchars($search_term); ?>"
        <?php if (!empty($brand_name)): ?>
            in <strong><?php echo htmlspecialchars($brand_name); ?></strong>
        <?php endif; ?>
    </h3>

    <div class="row">
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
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
                <p class="text-center text-danger">No products found matching your search.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include("inc/footer.php"); ?>

</body>
</html>
