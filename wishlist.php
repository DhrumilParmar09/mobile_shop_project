<?php

include("inc/header.php");
?>

<div class="container mt-5 mb-5">
    <h2>❤️ My Wishlist</h2>
    <div class="row">
        <?php
        if (!empty($_SESSION['wishlist'])):
            foreach ($_SESSION['wishlist'] as $item):
                $img = "products_image/" . $item['pimg'];
                if (!file_exists($img)) $img = "img/no-image.png";
        ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <img src="<?= $img ?>" class="card-img-top" style="height: 250px; object-fit: contain;">
                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($item['pnm']) ?></h5>
                    <p class="text-success">₹<?= $item['pprice'] ?></p>
                    <a href="single_page.php?pid=<?= $item['pid'] ?>" class="btn btn-primary btn-sm mb-2">View Details</a>
                    <form method="post" action="add_to_cart.php">
                        <input type="hidden" name="pid" value="<?= $item['pid'] ?>">
                        <input type="hidden" name="pnm" value="<?= $item['pnm'] ?>">
                        <input type="hidden" name="pprice" value="<?= $item['pprice'] ?>">
                        <input type="hidden" name="pimg" value="<?= $item['pimg'] ?>">
                        <button type="submit" class="btn btn-success btn-sm">Add to Cart</button>
                    </form>
                    <form method="post" action="remove_from_wishlist.php" class="mt-2">
                        <input type="hidden" name="pid" value="<?= $item['pid'] ?>">
                        <button type="submit" class="btn btn-outline-danger btn-sm">Remove</button>
                    </form>
                </div>
            </div>
        </div>
        <?php endforeach; else: ?>
            <div class="col-12"><div class="alert alert-info">No items in your wishlist.</div></div>
        <?php endif; ?>
    </div>
</div>

<?php include("inc/footer.php"); ?>
