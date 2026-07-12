<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'customer') {
    header("Location: ../login.php");
    exit();
}

require_once "../config/database.php";

$db = getDB();

$customer_id = $_SESSION['user_id'];

if (!isset($_GET['id'])) {
    header("Location: my_orders.php");
    exit();
}

$order_id = (int)$_GET['id'];

/*=================================
    GET ORDER
=================================*/

$stmt = $db->prepare("
SELECT *
FROM orders
WHERE id = ?
AND customer_id = ?
");

$stmt->execute([$order_id, $customer_id]);

$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    die("Order not found.");
}

/*=================================
    GET ORDER ITEMS
=================================*/

$itemStmt = $db->prepare("
SELECT
    order_items.*,
    products.name,
    products.images
FROM order_items
INNER JOIN products
ON products.id = order_items.product_id
WHERE order_items.order_id = ?
");

$itemStmt->execute([$order_id]);

$items = $itemStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>Order Details</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body class="bg-light">

<div class="container py-4">

<div class="d-flex justify-content-between align-items-center mb-4">

<h2>Order Details</h2>

<a href="my_orders.php" class="btn btn-secondary">

<i class="fas fa-arrow-left"></i>

Back

</a>

</div>

<div class="card mb-4">

<div class="card-header bg-primary text-white">

<h5 class="mb-0">

Order Information

</h5>

</div>

<div class="card-body">

<div class="row">

<div class="col-md-6">

<p><strong>Order Number:</strong> <?= htmlspecialchars($order['order_number']) ?></p>

<p><strong>Date:</strong> <?= date("d M Y", strtotime($order['created_at'])) ?></p>

<p><strong>Status:</strong>

<span class="badge bg-warning">

<?= ucfirst($order['status']) ?>

</span>

</p>

</div>

<div class="col-md-6">

<p><strong>Payment:</strong>

<?= ucfirst($order['payment_method']) ?>

</p>

<p><strong>Payment Status:</strong>

<?= ucfirst($order['payment_status']) ?>

</p>

<p><strong>Shipping Address:</strong><br>

<?= nl2br(htmlspecialchars($order['shipping_address'])) ?>

</p>

</div>

</div>

</div>

</div>

<div class="card">

<div class="card-header bg-success text-white">

<h5 class="mb-0">

Products

</h5>

</div>

<div class="card-body">

<table class="table table-bordered">

<thead>

<tr>

<th>Image</th>

<th>Product</th>

<th>Price</th>

<th>Qty</th>

<th>Total</th>

</tr>

</thead>

<tbody>
<?php foreach($items as $item): ?>

<?php

$image = "";

if(!empty($item['images'])){

    $imgs = json_decode($item['images'], true);

    if(is_array($imgs) && count($imgs)>0){

        $image = $imgs[0];

    }else{

        $image = $item['images'];

    }

}

?>

<tr>

    <td style="width:90px;">

        <?php if($image!=""): ?>

            <img
                src="../uploads/<?= htmlspecialchars($image); ?>"
                style="width:70px;height:70px;object-fit:cover;border-radius:6px;">

        <?php else: ?>

            <img
                src="../assets/images/no-image.png"
                style="width:70px;height:70px;object-fit:cover;border-radius:6px;">

        <?php endif; ?>

    </td>

    <td>

        <strong>

            <?= htmlspecialchars($item['name']); ?>

        </strong>

    </td>

    <td>

        Rs. <?= number_format($item['price'],2); ?>

    </td>

    <td>

        <?= $item['quantity']; ?>

    </td>

    <td>

        <strong class="text-success">

            Rs. <?= number_format($item['total'],2); ?>

        </strong>

    </td>

</tr>

<?php endforeach; ?>
</tbody>

<tfoot>

<tr>

    <th colspan="4" class="text-end">

        Grand Total

    </th>

    <th class="text-success">

        Rs. <?= number_format($order['final_amount'],2); ?>

    </th>

</tr>

</tfoot>

</table>

</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>