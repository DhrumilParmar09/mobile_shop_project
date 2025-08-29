<?php
include("inc/header.php");
include("inc/db.php");
?>
<!doctype html>
<html class="no-js" lang="zxx">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>D-MAROQ | Shop</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- HEAD CSS for single_product.php -->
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

</head>
<body>

<div class="container mt-5 mb-5">
    <!-- <div class="header-bottom header-sticky d-none d-lg-block d-xl-block"> -->
<h2>Categories</h2>
<div class="row">
    <div class="col-md-12 mb-4">
        <form method="get" action="">
            <select name="cid" class="form-control w-50" onchange="this.form.submit()">
                <option value="">All Categories</option>
                <?php
                $cat_query = "SELECT * FROM category WHERE c_status = '1'";
                $cat_result = mysqli_query($conn, $cat_query);
                if ($cat_result && mysqli_num_rows($cat_result) > 0) {
                    while ($cat = mysqli_fetch_assoc($cat_result)) {
                        $selected = (isset($_GET['cid']) && $_GET['cid'] == $cat['cid']) ? 'selected' : '';
                        echo '<option value="' . $cat['cid'] . '" ' . $selected . '>' . htmlspecialchars($cat['cat']) . '</option>';
                    }
                }
                ?>
            </select>
        </form>
        <hr>
    </div>

    <?php
    // Prepare product query based on selected category
    $whereClause = "";
    if (isset($_GET['cid']) && is_numeric($_GET['cid'])) {
        $cid = intval($_GET['cid']);
        $whereClause = "WHERE products.cat = (SELECT cat FROM category WHERE cid = $cid)";

    }

    $product_query = "SELECT * FROM products $whereClause ORDER BY p_time DESC";
    $product_result = mysqli_query($conn, $product_query);

    if ($product_result && mysqli_num_rows($product_result) > 0):
        while ($product = mysqli_fetch_assoc($product_result)):
            $image_path = "products_image/" . $product['pimg'];
            $image = (file_exists($image_path) && !empty($product['pimg'])) ? $image_path : "img/no-image.png";
    ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                <img src="<?= $image ?>" alt="<?= htmlspecialchars($product['pnm']) ?>" class="card-img-top" style="height: 250px; object-fit: contain;">
                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($product['pnm']) ?></h5>
                    <p class="text-success">₹<?= htmlspecialchars($product['pprice']) ?></p>
                    <p class="card-text">
                        <?php
                        $desc = htmlspecialchars($product['p_short_desc']);
                        echo strlen($desc) > 100 ? substr($desc, 0, 100) . '...' : $desc;
                        ?>
                    </p>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <a href="single_page.php?pid=<?= $product['pid'] ?>" class="btn btn-primary">View Details</a>
                            
                        <form method="post" action="add_to_wishlist.php" class="ml-2">
                            <input type="hidden" name="pid" value="<?= $product['pid'] ?>">
                            <input type="hidden" name="pnm" value="<?= htmlspecialchars($product['pnm']) ?>">
                            <input type="hidden" name="pprice" value="<?= $product['pprice'] ?>">
                            <input type="hidden" name="pimg" value="<?= $product['pimg'] ?>">
                            <button type="submit" class="btn btn-outline-danger" title="Add to Wishlist">
                                <i class="fa fa-heart-o"></i>
                            </button>
                        </form>
                    </div>
                            
                    <form method="post" action="add_to_cart.php">
                        <input type="hidden" name="pid" value="<?= $product['pid'] ?>">
                        <input type="hidden" name="pnm" value="<?= htmlspecialchars($product['pnm']) ?>">
                        <input type="hidden" name="pprice" value="<?= $product['pprice'] ?>">
                        <input type="hidden" name="pimg" value="<?= $product['pimg'] ?>">
                        <!-- <button type="submit" class="btn btn-success btn-block">Add to Cart</button> -->
</form>

                        <form method="post" action="add_to_cart.php">
    <input type="hidden" name="pid" value="<?= $product['pid'] ?>">
    <input type="hidden" name="pnm" value="<?= htmlspecialchars($product['pnm']) ?>">
    <input type="hidden" name="pprice" value="<?= $product['pprice'] ?>">
    <input type="hidden" name="pimg" value="<?= $product['pimg'] ?>">
    <button type="submit" class="btn btn-success btn-block">Add to Cart</button>
</form>

                </div>
            </div>
        </div>
    <?php
        endwhile;
    else:
        echo '<div class="col-12"><div class="alert alert-warning">No products available.</div></div>';
    endif;
    ?>
</div>
<!-- </div> -->


<?php include("inc/footer.php"); ?>
</body>
</html>
