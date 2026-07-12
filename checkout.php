<?php

session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'customer') {

    header("Location: ../login.php");
    exit();

}

require_once "../config/database.php";

$db = getDB();

$customer_id = $_SESSION['user_id'];

/*=================================
    FETCH CART ITEMS
=================================*/

$stmt = $db->prepare("

SELECT

    cart.id,
    cart.quantity,

    products.id AS product_id,
    products.name,
    products.price,
    products.images

FROM cart

INNER JOIN products

ON cart.product_id = products.id

WHERE cart.customer_id=?

");

$stmt->execute([$customer_id]);

$cartItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

if(count($cartItems)==0){

    header("Location: cart.php");
    exit();

}

$total = 0;

foreach($cartItems as $item){

    $total += ($item['price'] * $item['quantity']);

}

?>

<!DOCTYPE html>

<html>

<head>

<meta charset="UTF-8">

<title>Checkout</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<div class="container mt-5">

<div class="row">

<div class="col-lg-8">

<div class="card">

<div class="card-header bg-dark text-white">

<h4>

Checkout

</h4>

</div>

<div class="card-body">

<form

action="checkout_process.php"

method="POST">

<div class="mb-3">

<label class="form-label">

Shipping Address

</label>

<textarea

name="shipping_address"

class="form-control"

rows="4"

required></textarea>

</div>

<div class="mb-3">

<label class="form-label">

Payment Method

</label>

<select

name="payment_method"

class="form-select"

required>

<option value="Cash On Delivery">

Cash On Delivery

</option>

<option value="Bank Transfer">

Bank Transfer

</option>

<option value="EasyPaisa">

EasyPaisa

</option>

<option value="JazzCash">

JazzCash

</option>

</select>

</div>
<div class="col-lg-4">

    <div class="card">

        <div class="card-header bg-primary text-white">

            <h5>Order Summary</h5>

        </div>

        <div class="card-body">

            <?php foreach($cartItems as $item): ?>

                <?php

                $subTotal = $item['price'] * $item['quantity'];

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

                <div class="d-flex mb-3">

                    <?php if($image!=""): ?>

                        <img

                        src="../uploads/<?= htmlspecialchars($image); ?>"

                        style="width:60px;height:60px;object-fit:cover;border-radius:6px;">

                    <?php else: ?>

                        <img

                        src="../assets/images/no-image.png"

                        style="width:60px;height:60px;object-fit:cover;border-radius:6px;">

                    <?php endif; ?>

                    <div class="ms-3">

                        <strong>

                            <?= htmlspecialchars($item['name']); ?>

                        </strong>

                        <br>

                        Qty :
                        <?= $item['quantity']; ?>

                        <br>

                        Rs.
                        <?= number_format($subTotal,2); ?>

                    </div>

                </div>

            <?php endforeach; ?>

            <hr>

            <div class="d-flex justify-content-between">

                <strong>Total</strong>

                <strong class="text-success">

                    Rs. <?= number_format($total,2); ?>

                </strong>

            </div>

            <button

            type="submit"

            class="btn btn-success w-100 mt-4">

                <i class="fas fa-check-circle"></i>

                Place Order

            </button>

        </div>

    </div>

</div>

</div>

</form>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
