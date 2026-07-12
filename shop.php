<?php

session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'customer') {

    header("Location: ../login.php");
    exit();

}

require_once "../config/database.php";

$db = getDB();

/*==============================
    FETCH PRODUCTS
==============================*/

$stmt = $db->prepare("
SELECT
    products.*,
    brands.name AS brand_name,
    categories.name AS category_name
FROM products
LEFT JOIN brands
ON brands.id = products.brand_id
LEFT JOIN categories
ON categories.id = products.category_id
WHERE products.status='active'
ORDER BY products.id DESC
");

$stmt->execute();

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Shop</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

body{

background:#f5f6fa;

}

.sidebar{

min-height:100vh;
background:#1f2937;
color:#fff;

}

.sidebar h2{

font-weight:bold;

}

.sidebar a{

display:block;
padding:12px 20px;
color:#fff;
text-decoration:none;

}

.sidebar a:hover{

background:#374151;

}

.card{

border:none;
border-radius:12px;

}

</style>

</head>

<body>

<div class="container-fluid">

<div class="row">

<!-- Sidebar -->

<div class="col-md-3 col-lg-2 sidebar p-0">

<div class="text-center py-4">

<h2>MBCMS</h2>

<p>Clothing System</p>

</div>

<a href="dashboard.php">

<i class="fas fa-home"></i>

Dashboard

</a>

<a href="shop.php" class="bg-primary">

<i class="fas fa-store"></i>

Shop

</a>

<a href="cart.php">

<i class="fas fa-shopping-cart"></i>

Cart

</a>

<a href="my_orders.php">

<i class="fas fa-box"></i>

My Orders

</a>

<hr>

<a href="../logout.php" class="text-danger">

<i class="fas fa-sign-out-alt"></i>

Logout

</a>

</div>

<!-- Main Content -->

<div class="col-md-9 col-lg-10 p-4">

<div class="d-flex justify-content-between align-items-center mb-4">

<div>

<h2>Shop</h2>

<p class="text-muted">

Browse all available products

</p>

</div>

<input
type="text"
id="searchInput"
class="form-control w-25"
placeholder="Search Product...">

</div>

<div class="row" id="productGrid">
    <?php if(count($products) > 0): ?>

    <?php foreach($products as $product): ?>

        <?php

            $image = "";

            if(!empty($product['images'])){

                $imgs = json_decode($product['images'], true);

                if(is_array($imgs) && count($imgs) > 0){

                    $image = $imgs[0];

                }else{

                    $image = $product['images'];

                }

            }

        ?>

        <div class="col-md-4 col-lg-3 mb-4 product-item">

            <div class="card shadow-sm h-100">

                <?php if($image!=""): ?>

                    <img
                        src="../uploads/<?= htmlspecialchars($image); ?>"
                        class="card-img-top"
                        alt="<?= htmlspecialchars($product['name']); ?>"
                        style="height:230px;object-fit:cover;">

                <?php else: ?>

                    <img
                        src="../assets/images/no-image.png"
                        class="card-img-top"
                        alt="No Image"
                        style="height:230px;object-fit:cover;">

                <?php endif; ?>

                <div class="card-body">

                    <span class="badge bg-primary mb-2">

                        <?= htmlspecialchars($product['brand_name']); ?>

                    </span>

                    <h5 class="card-title">

                        <?= htmlspecialchars($product['name']); ?>

                    </h5>

                    <p class="text-muted small mb-2">

                        Category :
                        <?= htmlspecialchars($product['category_name']); ?>

                    </p>

                    <?php if(!empty($product['color'])): ?>

                        <p class="mb-1">

                            <strong>Color:</strong>

                            <?= htmlspecialchars($product['color']); ?>

                        </p>

                    <?php endif; ?>

                    <?php if(!empty($product['size'])): ?>

                        <p class="mb-1">

                            <strong>Size:</strong>

                            <?= htmlspecialchars($product['size']); ?>

                        </p>

                    <?php endif; ?>

                    <h4 class="text-success mt-3">

                        Rs.
                        <?= number_format($product['price'],2); ?>

                    </h4>

                    <?php if($product['stock']>0): ?>

                        <span class="badge bg-success">

                            In Stock
                            (<?= $product['stock']; ?>)

                        </span>

                    <?php else: ?>

                        <span class="badge bg-danger">

                            Out Of Stock

                        </span>

                    <?php endif; ?>

                </div>

                <div class="card-footer bg-white border-0">

                    <?php if($product['stock']>0): ?>

                        <button
                            class="btn btn-primary w-100 addCartBtn"
                            data-id="<?= $product['id']; ?>">

                            <i class="fas fa-shopping-cart"></i>

                            Add To Cart

                        </button>

                    <?php else: ?>

                        <button
                            class="btn btn-secondary w-100"
                            disabled>

                            Out Of Stock

                        </button>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    <?php endforeach; ?>

<?php else: ?>

    <div class="col-12">

        <div class="alert alert-warning text-center">

            <h5>No Products Found.</h5>

        </div>

    </div>

<?php endif; ?>

</div>
</div>

<script>

document.getElementById("searchInput").addEventListener("keyup", function(){

    let value = this.value.toLowerCase();

    let cards = document.querySelectorAll(".product-item");

    cards.forEach(function(card){

        let text = card.innerText.toLowerCase();

        if(text.indexOf(value) > -1){

            card.style.display = "";

        }else{

            card.style.display = "none";

        }

    });

});


document.querySelectorAll(".addCartBtn").forEach(function(button){

    button.addEventListener("click", function(){

        let productId = this.getAttribute("data-id");

        window.location.href = "cart_process.php?action=add&id=" + productId;

    });

});

</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
