<?php
include("inc/header.php");
include("inc/db.php");
?>
<!doctype html>
<html class="no-js" lang="zxx">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>D-MAROQ</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="img/favicon logo.png">
    <!-- All Required CSS -->
    <link rel="stylesheet" href="css/material-design-iconic-font.min.css">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/fontawesome-stars.css">
    <link rel="stylesheet" href="css/meanmenu.css">
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/slick.css">
    <link rel="stylesheet" href="css/animate.css">
    <link rel="stylesheet" href="css/jquery-ui.min.css">
    <link rel="stylesheet" href="css/venobox.css">
    <link rel="stylesheet" href="css/nice-select.css">
    <link rel="stylesheet" href="css/magnific-popup.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/helper.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <script src="js/vendor/modernizr-2.8.3.min.js"></script>
</head>
<body>

<div class="container mt-5 mb-5">
<?php
if (isset($_GET['cid']) && is_numeric($_GET['cid'])) {
    $cid = $_GET['cid'];

    // Fetch category info
    $cat_query = "SELECT * FROM category WHERE cid = $cid";
    $cat_result = mysqli_query($conn, $cat_query);

    if (mysqli_num_rows($cat_result) > 0) {
        $category = mysqli_fetch_assoc($cat_result);
        $catname = $category['cat'];
        ?>
        <h2 class="mb-4"><a href="shop.php?cid=<?php echo $cid; ?>">Category: </a> <?php echo htmlspecialchars($catname); ?></h2>
        <img src="categorys_image/<?php echo htmlspecialchars($category['cimg']); ?>" 
             alt="<?php echo htmlspecialchars($catname); ?>" 
             class="img-fluid mb-5" style="max-height: auto; object-fit: contain;">

        <?php
        // Fetch products
        $product_query = "SELECT * FROM products WHERE LOWER(cat) = LOWER('$catname')";
        $product_result = mysqli_query($conn, $product_query);

        if (mysqli_num_rows($product_result) > 0) {
            echo '<div class="row">';
            while ($product = mysqli_fetch_assoc($product_result)) {
                // Check image file exists
                $image_path = "products_image/" . $product['pimg'];
                $image = file_exists($image_path) ? $image_path : "img/no-image.png";
                ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow">
                        <img src="<?php echo $image; ?>" 
                             class="card-img-top" 
                             alt="<?php echo htmlspecialchars($product['pnm']); ?>" 
                             style="height: 150px; object-fit: contain;">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($product['pnm']); ?></h5>
                            <p class="card-text text-success">₹<?php echo htmlspecialchars($product['pprice']); ?></p>
                            <p class="card-text"><?php echo htmlspecialchars($product['p_short_desc']); ?></p>
                            <div class="d-flex justify-content-between align-items-center">
    <a href="single_page.php?pid=<?php echo $product['pid']; ?>" class="btn btn-primary">View Details</a>

    <form action="add_to_wishlist.php" method="post" class="ml-2">
        <input type="hidden" name="pid" value="<?php echo $product['pid']; ?>">
        <input type="hidden" name="pnm" value="<?php echo htmlspecialchars($product['pnm']); ?>">
        <input type="hidden" name="pprice" value="<?php echo $product['pprice']; ?>">
        <input type="hidden" name="pimg" value="<?php echo $product['pimg']; ?>">
        <button type="submit" class="btn btn-outline-danger" title="Add to Wishlist">
            <i class="fa fa-heart-o"></i>
        </button>
    </form>
</div>
                        </div>
                    </div>
                </div>
                <?php
            }
            echo '</div>';
        } else {
            echo '<div class="alert alert-info">No products found in this category.</div>';
        }

    } else {
        echo '<div class="alert alert-danger">Category not found.</div>';
    }

} else {
    echo '<div class="alert alert-warning">No category selected. Please <a href="index.php">go back</a> and choose a category.</div>';
}
?>
</div>

<?php include("inc/footer.php"); ?>
</body>
</html>
