<?php

session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'customer') {

    header("Location: ../login.php");
    exit();

}

require_once "../config/database.php";

$db = getDB();

$customer_id = $_SESSION['user_id'];

/*==============================
    FETCH CART ITEMS
==============================*/

$stmt = $db->prepare("

SELECT

    cart.id AS cart_id,
    cart.quantity,

    products.id,
    products.name,
    products.price,
    products.images,
    products.stock,

    brands.name AS brand_name

FROM cart

INNER JOIN products
ON cart.product_id = products.id

LEFT JOIN brands
ON products.brand_id = brands.id

WHERE cart.customer_id=?

ORDER BY cart.id DESC

");

$stmt->execute([$customer_id]);

$cartItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total = 0;

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>My Cart</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

body{

background:#f5f6fa;

}

.sidebar{

background:#1f2937;
min-height:100vh;

}

.sidebar a{

display:block;
padding:12px 20px;
text-decoration:none;
color:#fff;

}

.sidebar a:hover{

background:#374151;

}

.card{

border:none;
border-radius:10px;

}

</style>

</head>

<body>

<div class="container-fluid">

<div class="row">

<div class="col-md-2 sidebar p-0">

<div class="text-center text-white py-4">

<h3>MBCMS</h3>

</div>

<a href="dashboard.php">

<i class="fas fa-home"></i>

Dashboard

</a>

<a href="shop.php">

<i class="fas fa-store"></i>

Shop

</a>

<a href="cart.php"
class="bg-primary">

<i class="fas fa-shopping-cart"></i>

Cart

</a>

<a href="my_orders.php">

<i class="fas fa-box"></i>

My Orders

</a>

<a href="../logout.php"
class="text-danger">

<i class="fas fa-sign-out-alt"></i>

Logout

</a>

</div>

<div class="col-md-10 p-4">

<h2>

My Cart

<span class="badge bg-primary">

<?= count($cartItems) ?>

</span>

</h2>

<hr>
<?php if(count($cartItems)>0): ?>

<div class="row">

    <div class="col-lg-8">

        <div class="card">

            <div class="card-body">

                <table class="table align-middle">

                    <thead>

                        <tr>

                            <th>Image</th>

                            <th>Product</th>

                            <th>Price</th>

                            <th>Qty</th>

                            <th>Total</th>

                            <th>Action</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach($cartItems as $item): ?>

                        <?php

                            $image="";

                            if(!empty($item['images'])){

                                $imgs=json_decode($item['images'],true);

                                if(is_array($imgs) && count($imgs)>0){

                                    $image=$imgs[0];

                                }else{

                                    $image=$item['images'];

                                }

                            }

                            $subTotal = $item['price'] * $item['quantity'];

                            $total += $subTotal;

                        ?>

                        <tr>

                            <td width="100">

                                <?php if($image!=""): ?>

                                    <img

                                    src="../uploads/<?= htmlspecialchars($image); ?>"

                                    style="width:80px;height:80px;object-fit:cover;border-radius:8px;">

                                <?php else: ?>

                                    <img

                                    src="../assets/images/no-image.png"

                                    style="width:80px;height:80px;object-fit:cover;">

                                <?php endif; ?>

                            </td>

                            <td>

                                <strong>

                                    <?= htmlspecialchars($item['name']); ?>

                                </strong>

                                <br>

                                <small class="text-muted">

                                    <?= htmlspecialchars($item['brand_name']); ?>

                                </small>

                            </td>

                            <td>

                                Rs.

                                <?= number_format($item['price'],2); ?>

                            </td>

                            <td>

                                <form action="cart_process.php" method="POST">

                                    <input
                                    type="hidden"
                                    name="cart_id"
                                    value="<?= $item['cart_id']; ?>">

                                    <input

                                    type="number"

                                    name="quantity"

                                    value="<?= $item['quantity']; ?>"

                                    min="1"

                                    max="<?= $item['stock']; ?>"

                                    class="form-control mb-2"

                                    style="width:80px;">

                                    <button

                                    type="submit"

                                    name="update_cart"

                                    class="btn btn-sm btn-primary">

                                    Update

                                    </button>

                                </form>

                            </td>

                            <td>

                                <strong>

                                Rs.

                                <?= number_format($subTotal,2); ?>

                                </strong>

                            </td>

                            <td>

                                <a

                                href="cart_process.php?remove=<?= $item['cart_id']; ?>"

                                class="btn btn-danger btn-sm"

                                onclick="return confirm('Remove this product?')">

                                <i class="fas fa-trash"></i>

                                </a>

                            </td>

                        </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    <div class="col-lg-4">

        <div class="card">

            <div class="card-body">

                <h4>Order Summary</h4>

                <hr>

                <div class="d-flex justify-content-between">

                    <span>Subtotal</span>

                    <strong>

                    Rs. <?= number_format($total,2); ?>

                    </strong>

                </div>

                <div class="d-flex justify-content-between mt-2">

                    <span>Shipping</span>

                    <span class="text-success">

                    Free

                    </span>

                </div>

                <hr>

                <div class="d-flex justify-content-between">

                    <h5>Total</h5>

                    <h5 class="text-success">

                    Rs. <?= number_format($total,2); ?>

                    </h5>

                </div>

                <a

                href="checkout.php"

                class="btn btn-success w-100 mt-4">

                Proceed To Checkout

                </a>

            </div>

        </div>

    </div>

</div>

<?php else: ?>

<div class="alert alert-warning text-center mt-4">

    <h4>Your Cart Is Empty</h4>

    <a href="shop.php" class="btn btn-primary mt-3">

        Continue Shopping

    </a>

</div>

<?php endif; ?>
</div>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>