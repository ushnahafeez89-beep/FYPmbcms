<?php
require_once '../config/database.php';
require_once '../includes/header.php';

$db = getDB();

$user_id = $_SESSION['user_id'];

/* ===============================
   Dashboard Statistics
================================= */

// Total Products
$totalProducts = $db->query("
    SELECT COUNT(*) FROM products
")->fetchColumn();

// My Orders
$stmt = $db->prepare("
    SELECT COUNT(*)
    FROM orders
    WHERE customer_id = ?
");

$stmt->execute([$_SESSION['user_id']]);

$totalOrders = $stmt->fetchColumn();
$stmt->execute([$user_id]);
$totalOrders = $stmt->fetchColumn();

// Active Promotions
$activePromotions = $db->query("
    SELECT COUNT(*)
    FROM promotions
    WHERE status='active'
")->fetchColumn();

// Cart Count (Session)
/*=================================
    CART COUNT
=================================*/

$cartStmt = $db->prepare("
    SELECT COUNT(*)
    FROM cart
    WHERE customer_id = ?
");

$cartStmt->execute([$_SESSION['user_id']]);

$cartCount = $cartStmt->fetchColumn();

// Latest Products
$products = $db->query("
  SELECT
products.*,
brands.name AS brand_name
FROM products
LEFT JOIN brands
ON products.brand_id = brands.id
WHERE products.status='active'
LIMIT 4
")->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container-fluid">

<div class="row">

<?php include '../includes/sidebar.php'; ?>

<div class="col-md-9 col-lg-10 p-4">

<div class="d-flex justify-content-between align-items-center mb-4">

<div>

<h2 class="fw-bold">
Welcome Back,
<?= htmlspecialchars($_SESSION['name']); ?> 👋
</h2>

<p class="text-muted">
Discover the latest fashion collections.
</p>

</div>

<span class="badge bg-primary fs-6">

<?= date("d M Y"); ?>

</span>

</div>

<div class="row">

<div class="col-md-3">

<div class="card shadow-sm border-0 text-center p-4">

<i class="fas fa-box fa-2x text-primary mb-3"></i>

<h2><?= $totalProducts; ?></h2>

<p class="mb-0">
Products
</p>

</div>

</div>

<div class="col-md-3">

<div class="card shadow-sm border-0 text-center p-4">

<i class="fas fa-shopping-bag fa-2x text-success mb-3"></i>

<h2><?= $totalOrders; ?></h2>

<p class="mb-0">
My Orders
</p>

</div>

</div>

<div class="col-md-3">

<div class="card shadow-sm border-0 text-center p-4">

<i class="fas fa-shopping-cart fa-2x text-warning mb-3"></i>

<h2><?= $cartCount; ?></h2>

<p class="mb-0">
Cart Items
</p>

</div>

</div>

<div class="col-md-3">

<div class="card shadow-sm border-0 text-center p-4">

<i class="fas fa-tags fa-2x text-danger mb-3"></i>

<h2><?= $activePromotions; ?></h2>

<p class="mb-0">
Active Promotions
</p>

</div>

</div>

</div>
<!-- ===========================
     Featured Products
=========================== -->

<div class="card shadow-sm border-0 mt-4">

    <div class="card-header bg-dark text-white">

        <h5 class="mb-0">

            <i class="fas fa-star text-warning"></i>

            Featured Products

        </h5>

    </div>

    <div class="card-body">

        <div class="row">

            <?php if(count($products)>0): ?>

                <?php foreach($products as $product): ?>

                    <div class="col-md-3 mb-4">

                        <div class="card h-100 shadow-sm">

           <?php

$image = "";

if (!empty($product['images'])) {

    $imgs = json_decode($product['images'], true);

    if (is_array($imgs) && count($imgs) > 0) {
        $image = $imgs[0];
    } else {
        $image = $product['images'];
    }

}

?>

<?php if($image!=""): ?>

<img
    src="../uploads/<?= htmlspecialchars($image); ?>"
    class="card-img-top"
    style="height:220px;object-fit:cover;">

<?php else: ?>

<img
    src="../assets/images/no-image.png"
    class="card-img-top"
    style="height:220px;object-fit:cover;">

<?php endif; ?>
                            <div class="card-body">

                                <h6>

                                    <?= htmlspecialchars($product['name']); ?>

                                </h6>

                                <small class="text-muted">

                                    <?= htmlspecialchars($product['brand_name']); ?>

                                </small>

                                <h5 class="text-success mt-2">

                                    Rs.
                                    <?= number_format($product['price'],2); ?>

                                </h5>

                            </div>

                            <div class="card-footer bg-white border-0">

                                <a
                                    href="shop.php"
                                    class="btn btn-primary w-100">

                                    View Product

                                </a>

                            </div>

                        </div>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="col-12">

                    <div class="alert alert-warning">

                        No Products Available.

                    </div>

                </div>

            <?php endif; ?>

        </div>

    </div>

</div>

<!-- ===========================
      Quick Actions
=========================== -->

<div class="row mt-4">

    <div class="col-md-4">

        <a
            href="shop.php"
            class="btn btn-primary w-100 p-3">

            <i class="fas fa-store"></i>

            Shop Now

        </a>

    </div>

    <div class="col-md-4">

        <a
            href="cart.php"
            class="btn btn-success w-100 p-3">

            <i class="fas fa-shopping-cart"></i>

            View Cart

        </a>

    </div>

    <div class="col-md-4">

        <a
            href="my_orders.php"
            class="btn btn-warning w-100 p-3 text-white">

            <i class="fas fa-box"></i>

            My Orders

        </a>

    </div>

</div>

</div>

</div>

</div>

<?php require_once '../includes/footer.php'; ?>
