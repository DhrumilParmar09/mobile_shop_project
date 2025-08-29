<?php
include("inc/header.php");
include("inc/db.php");

if (isset($_GET['pid']) && is_numeric($_GET['pid'])) {
    $pid = $_GET['pid'];

    $p_q = "SELECT * FROM products WHERE pid = $pid AND p_status = 1";
    $p_res = mysqli_query($conn, $p_q);

    if (mysqli_num_rows($p_res) > 0) {
        $p_row = mysqli_fetch_assoc($p_res);
        $full_desc = htmlspecialchars($p_row['p_short_desc']);
        $short_desc = mb_strimwidth($full_desc, 0, 160, '...');
?>

<!-- content-wraper start -->
<div class="content-wraper">
    <div class="container">
        <div class="row single-product-area pt-60 pb-50">
            <!-- Product Image -->
            <div class="col-lg-5 col-md-6">
                <div class="product-details-left">
                    <div class="product-details-images">
                        <div class="lg-image">
                            <a class="popup-img venobox" href="products_image/<?php echo $p_row['pimg']; ?>" data-gall="myGallery">
                                <img src="products_image/<?php echo $p_row['pimg']; ?>" alt="Product Image">
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Product Info -->
            <div class="col-lg-7 col-md-6">
                <div class="product-details-view-content">
                    <div class="product-info">
                        <h2><?php echo htmlspecialchars($p_row['pnm']); ?></h2>

                        <!-- Price -->
                        <div class="price-box pt-20">
                            <span class="new-price">₹<?php echo htmlspecialchars($p_row['pprice']); ?></span>
                        </div>

                        <!-- Rating -->
                        <div class="rating-box mt-3">
                            <div class="d-flex align-items-center">
                                <div class="rating-stars">
                                    <span class="fa fa-star checked text-warning"></span>
                                    <span class="fa fa-star checked text-warning"></span>
                                    <span class="fa fa-star checked text-warning"></span>
                                    <span class="fa fa-star-half-o text-warning"></span>
                                    <span class="fa fa-star-o text-warning"></span>
                                </div>
                                <span class="ml-2">(3.5 out of 5)</span>
                            </div>
                            <p class="text-muted small mt-1">153 ratings and 28 reviews</p>
                        </div>

                        <!-- Description -->
                        <div class="product-desc pt-20">
                            <p id="desc-short"><?php echo $short_desc; ?> <a href="javascript:void(0);" onclick="toggleDesc()">See More</a></p>
                            <p id="desc-full" style="display:none;"><?php echo $full_desc; ?> <a href="javascript:void(0);" onclick="toggleDesc()">See Less</a></p>
                        </div>

                        <!-- Specifications -->
                        <div class="product-specifications pt-4">
                            <h4>Specifications</h4>
                            <table class="table table-bordered mt-3">
                                <tr><th>RAM</th><td><?php echo htmlspecialchars($p_row['pram']); ?></td></tr>
                                <tr><th>Camera</th><td><?php echo htmlspecialchars($p_row['pcamera']); ?></td></tr>
                                <tr><th>Battery</th><td><?php echo htmlspecialchars($p_row['pbattery']); ?></td></tr>
                                <tr><th>Display</th><td><?php echo htmlspecialchars($p_row['pdisplay']); ?></td></tr>
                                <tr><th>Processor</th><td><?php echo htmlspecialchars($p_row['pprocessor']); ?></td></tr>
                                <tr><th>Version</th><td><?php echo htmlspecialchars($p_row['pversion']); ?></td></tr>
                            </table>
                        </div>

                        <!-- ✅ Add to Cart & Wishlist -->
<div class="single-add-to-cart mt-4 d-flex align-items-center gap-2">
    <!-- Add to Cart -->
    <form action="add_to_cart.php" method="post" class="d-inline-flex">
        <input type="hidden" name="pid" value="<?php echo $p_row['pid']; ?>">
        <input type="hidden" name="pnm" value="<?php echo htmlspecialchars($p_row['pnm']); ?>">
        <input type="hidden" name="pprice" value="<?php echo $p_row['pprice']; ?>">
        <input type="hidden" name="pimg" value="<?php echo $p_row['pimg']; ?>">
        <button class="btn btn-success" type="submit">Add to Cart</button>
    </form>

    <!-- ❤️ Add to Wishlist -->
    <form action="add_to_wishlist.php" method="post" class="d-inline-flex ml-2">
        <input type="hidden" name="pid" value="<?php echo $p_row['pid']; ?>">
        <input type="hidden" name="pnm" value="<?php echo htmlspecialchars($p_row['pnm']); ?>">
        <input type="hidden" name="pprice" value="<?php echo $p_row['pprice']; ?>">
        <input type="hidden" name="pimg" value="<?php echo $p_row['pimg']; ?>">
        <button type="submit" class="btn btn-outline-danger" title="Add to Wishlist">
            <i class="fa fa-heart-o"></i>
        </button>
    </form>
</div>


                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- content-wraper end -->

<!-- JS Toggle -->
<script>
function toggleDesc() {
    var shortDesc = document.getElementById("desc-short");
    var fullDesc = document.getElementById("desc-full");

    if (shortDesc.style.display === "none") {
        shortDesc.style.display = "block";
        fullDesc.style.display = "none";
    } else {
        shortDesc.style.display = "none";
        fullDesc.style.display = "block";
    }
}
</script>

<?php
    } else {
        echo "<div class='container mt-5 alert alert-danger'>Product not found or disabled.</div>";
    }
} else {
    echo "<div class='container mt-5 alert alert-warning'>Invalid product ID.</div>";
}

include("inc/footer.php");
?>
