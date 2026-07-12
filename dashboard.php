<?php
// admin/dashboard.php

require_once '../config/database.php';
require_once '../includes/functions.php';
require_once '../includes/header.php';

$db = getDB();

$page_title = "Dashboard";

/* ===========================
   DASHBOARD COUNTS
=========================== */

$totalProducts = $db->query("SELECT COUNT(*) FROM products")->fetchColumn();

$totalBrands = $db->query("SELECT COUNT(*) FROM brands")->fetchColumn();

$totalCategories = $db->query("SELECT COUNT(*) FROM categories")->fetchColumn();

$totalUsers = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();

$lowStock = $db->query("
SELECT COUNT(*)
FROM products
WHERE stock<=5
")->fetchColumn();

/* ===========================
   RECENT PRODUCTS
=========================== */

$recentProducts = $db->query("
SELECT
p.*,
b.name AS brand_name,
c.name AS category_name

FROM products p

LEFT JOIN brands b
ON p.brand_id=b.id

LEFT JOIN categories c
ON p.category_id=c.id

ORDER BY p.id DESC
LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

?>

<div class="container-fluid">

<div class="row">

<?php include '../includes/sidebar.php'; ?>

<div class="col-md-9 col-lg-10 p-4">

<div class="d-flex justify-content-between align-items-center mb-4">

<div>

<h2 class="fw-bold">

Welcome,
<?= htmlspecialchars($_SESSION['name']); ?> 👋

</h2>

<p class="text-muted">

Multi Brand Clothing Management System

</p>

</div>

</div>

<div class="row">

<div class="col-lg-3 col-md-6 mb-4">

<div class="card shadow border-0">

<div class="card-body text-center">

<i class="fas fa-box fa-3x text-primary mb-3"></i>

<h6>Total Products</h6>

<h2 class="fw-bold">

<?= $totalProducts; ?>

</h2>

</div>

</div>

</div>

<div class="col-lg-3 col-md-6 mb-4">

<div class="card shadow border-0">

<div class="card-body text-center">

<i class="fas fa-tags fa-3x text-success mb-3"></i>

<h6>Total Brands</h6>

<h2 class="fw-bold">

<?= $totalBrands; ?>

</h2>

</div>

</div>

</div>

<div class="col-lg-3 col-md-6 mb-4">

<div class="card shadow border-0">

<div class="card-body text-center">

<i class="fas fa-layer-group fa-3x text-warning mb-3"></i>

<h6>Total Categories</h6>

<h2 class="fw-bold">

<?= $totalCategories; ?>

</h2>

</div>

</div>

</div>

<div class="col-lg-3 col-md-6 mb-4">

<div class="card shadow border-0">

<div class="card-body text-center">

<i class="fas fa-users fa-3x text-danger mb-3"></i>

<h6>Total Users</h6>

<h2 class="fw-bold">

<?= $totalUsers; ?>

</h2>

</div>

</div>

</div>

</div>

<div class="row">

<div class="col-lg-12">

<div class="alert alert-warning">

<strong>Low Stock Products :</strong>

<?= $lowStock; ?>

</div>

</div>

</div>

<div class="card shadow mt-3">

<div class="card-header bg-dark text-white">

<h5 class="mb-0">

Recent Products

</h5>

</div>

<div class="card-body">

<div class="table-responsive">

<table
class="table table-bordered table-hover align-middle"
id="productsTable">

<thead class="table-dark">

<tr>

<th>ID</th>

<th>Product</th>

<th>Brand</th>

<th>Category</th>

<th>Price</th>

<th>Stock</th>

<th>Status</th>

</tr>

</thead>

<tbody>
    <?php if(!empty($recentProducts)): ?>

<?php foreach($recentProducts as $product): ?>

<tr>

    <td>

        <?= $product['id']; ?>

    </td>

    <td>

        <?= htmlspecialchars($product['name']); ?>

    </td>

    <td>

        <?= htmlspecialchars($product['brand_name']); ?>

    </td>

    <td>

        <?= htmlspecialchars($product['category_name']); ?>

    </td>

    <td>

        Rs. <?= number_format($product['price'],2); ?>

    </td>

    <td>

        <?php if($product['stock']<=5): ?>

            <span class="badge bg-danger">

                <?= $product['stock']; ?>

            </span>

        <?php else: ?>

            <span class="badge bg-success">

                <?= $product['stock']; ?>

            </span>

        <?php endif; ?>

    </td>

    <td>

        <?php if($product['status']=="active"): ?>

            <span class="badge bg-success">

                Active

            </span>

        <?php elseif($product['status']=="inactive"): ?>

            <span class="badge bg-secondary">

                Inactive

            </span>

        <?php else: ?>

            <span class="badge bg-danger">

                Out Of Stock

            </span>

        <?php endif; ?>

    </td>

</tr>

<?php endforeach; ?>

<?php else: ?>

<tr>

    <td colspan="7" class="text-center">

        No Products Found

    </td>

</tr>

<?php endif; ?>

</tbody>

</table>

</div>

</div>

</div>

</div>

<div class="row mt-4">

<div class="col-lg-6 mb-4">

<div class="card shadow border-0">

<div class="card-header bg-primary text-white">

<h5 class="mb-0">

System Information

</h5>

</div>

<div class="card-body">

<table class="table table-bordered">

<tr>

<th>PHP Version</th>

<td><?= phpversion(); ?></td>

</tr>

<tr>

<th>Server</th>

<td><?= $_SERVER['SERVER_SOFTWARE']; ?></td>

</tr>

<tr>

<th>Date</th>

<td><?= date("d M Y"); ?></td>

</tr>

<tr>

<th>Time</th>

<td><?= date("h:i:s A"); ?></td>

</tr>

</table>

</div>

</div>

</div>

<div class="col-lg-6 mb-4">

<div class="card shadow border-0">

<div class="card-header bg-success text-white">

<h5 class="mb-0">

Dashboard Summary

</h5>

</div>

<div class="card-body">

<ul class="list-group">

<li class="list-group-item d-flex justify-content-between">

<span>Total Products</span>

<strong><?= $totalProducts; ?></strong>

</li>

<li class="list-group-item d-flex justify-content-between">

<span>Total Brands</span>

<strong><?= $totalBrands; ?></strong>

</li>

<li class="list-group-item d-flex justify-content-between">

<span>Total Categories</span>

<strong><?= $totalCategories; ?></strong>

</li>

<li class="list-group-item d-flex justify-content-between">

<span>Total Users</span>

<strong><?= $totalUsers; ?></strong>

</li>

<li class="list-group-item d-flex justify-content-between">

<span>Low Stock</span>

<strong class="text-danger"><?= $lowStock; ?></strong>

</li>

</ul>

</div>

</div>

</div>

</div>
<div class="row mt-4">

    <div class="col-lg-6 mb-4">

        <div class="card shadow border-0">

            <div class="card-header bg-info text-white">

                <h5 class="mb-0">

                    Quick Actions

                </h5>

            </div>

            <div class="card-body">

                <div class="d-grid gap-2">

                    <a href="products.php" class="btn btn-primary">

                        <i class="fas fa-box"></i>

                        Manage Products

                    </a>

                    <a href="brands.php" class="btn btn-success">

                        <i class="fas fa-tags"></i>

                        Manage Brands

                    </a>

                    <a href="categories.php" class="btn btn-warning text-dark">

                        <i class="fas fa-layer-group"></i>

                        Manage Categories

                    </a>

                    <a href="users.php" class="btn btn-secondary">

                        <i class="fas fa-users"></i>

                        Manage Users

                    </a>

                </div>

            </div>

        </div>

    </div>

    <div class="col-lg-6 mb-4">

        <div class="card shadow border-0">

            <div class="card-header bg-dark text-white">

                <h5 class="mb-0">

                    Administrator

                </h5>

            </div>

            <div class="card-body">

                <table class="table table-borderless">

                    <tr>

                        <th width="35%">Name</th>

                        <td>

                            <?= htmlspecialchars($_SESSION['name']); ?>

                        </td>

                    </tr>

                    <tr>

                        <th>Role</th>

                        <td>

                            Administrator

                        </td>

                    </tr>

                    <tr>

                        <th>Login Date</th>

                        <td>

                            <?= date("d M Y"); ?>

                        </td>

                    </tr>

                    <tr>

                        <th>Login Time</th>

                        <td>

                            <?= date("h:i A"); ?>

                        </td>

                    </tr>

                    <tr>

                        <th>Status</th>

                        <td>

                            <span class="badge bg-success">

                                Online

                            </span>

                        </td>

                    </tr>

                </table>

            </div>

        </div>

    </div>

</div>
</div>

</div>

</div>

<?php require_once '../includes/footer.php'; ?>

<script>

$(document).ready(function () {

    if ($.fn.DataTable) {

        $('#productsTable').DataTable({

            responsive: true,

            pageLength: 5,

            ordering: true,

            searching: false,

            info: false,

            lengthChange: false,

            autoWidth: false,

            destroy: true

        });

    }

});

</script>

</body>

</html>