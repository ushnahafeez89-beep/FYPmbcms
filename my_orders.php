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
    GET CUSTOMER ORDERS
==============================*/

$stmt = $db->prepare("
SELECT
    id,
    order_number,
    total_amount,
    final_amount,
    status,
    payment_status,
    payment_method,
    shipping_address,
    created_at
FROM orders
WHERE customer_id = ?
ORDER BY id DESC
");

$stmt->execute([$customer_id]);

$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Orders</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

<div class="container-fluid">

<div class="row">

<!-- Sidebar -->

<div class="col-md-3 col-lg-2 bg-dark text-white min-vh-100 p-3">

<h4 class="mb-4">Customer Panel</h4>

<a href="dashboard.php" class="btn btn-dark w-100 text-start mb-2">
<i class="fas fa-home"></i> Dashboard
</a>

<a href="shop.php" class="btn btn-dark w-100 text-start mb-2">
<i class="fas fa-store"></i> Shop
</a>

<a href="cart.php" class="btn btn-dark w-100 text-start mb-2">
<i class="fas fa-shopping-cart"></i> Cart
</a>

<a href="my_orders.php" class="btn btn-primary w-100 text-start mb-2">
<i class="fas fa-box"></i> My Orders
</a>

<a href="../logout.php" class="btn btn-danger w-100 text-start">
<i class="fas fa-sign-out-alt"></i> Logout
</a>

</div>

<div class="col-md-9 col-lg-10 p-4">

<h2>My Orders</h2>

<p class="text-muted">
View all your placed orders.
</p>
<?php if(count($orders)>0): ?>

<div class="card shadow">

    <div class="card-header bg-primary text-white">

        <h5 class="mb-0">
            <i class="fas fa-box"></i>
            Order History
        </h5>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-hover align-middle">

                <thead class="table-dark">

                    <tr>

                        <th>Order #</th>

                        <th>Date</th>

                        <th>Total</th>

                        <th>Payment</th>

                        <th>Status</th>

                        <th>Action</th>

                    </tr>

                </thead>

                <tbody>

                <?php foreach($orders as $order): ?>

                    <tr>

                        <td>

                            <strong>
                                <?= htmlspecialchars($order['order_number']); ?>
                            </strong>

                        </td>

                        <td>

                            <?= date("d M Y", strtotime($order['created_at'])); ?>

                        </td>

                        <td class="text-success fw-bold">

                            Rs. <?= number_format($order['final_amount'],2); ?>

                        </td>

                        <td>

                            <?php if($order['payment_status']=="paid"): ?>

                                <span class="badge bg-success">
                                    Paid
                                </span>

                            <?php elseif($order['payment_status']=="pending"): ?>

                                <span class="badge bg-warning text-dark">
                                    Pending
                                </span>

                            <?php else: ?>

                                <span class="badge bg-danger">
                                    Failed
                                </span>

                            <?php endif; ?>

                        </td>

                        <td>

                            <?php

                            switch($order['status']){

                                case 'pending':
                                    echo '<span class="badge bg-secondary">Pending</span>';
                                    break;

                                case 'processing':
                                    echo '<span class="badge bg-primary">Processing</span>';
                                    break;

                                case 'shipped':
                                    echo '<span class="badge bg-info">Shipped</span>';
                                    break;

                                case 'delivered':
                                    echo '<span class="badge bg-success">Delivered</span>';
                                    break;

                                case 'cancelled':
                                    echo '<span class="badge bg-danger">Cancelled</span>';
                                    break;

                                case 'returned':
                                    echo '<span class="badge bg-dark">Returned</span>';
                                    break;

                                default:
                                    echo '<span class="badge bg-secondary">'.ucfirst($order['status']).'</span>';

                            }

                            ?>

                        </td>

                        <td>

                            <a href="order_details.php?id=<?= $order['id']; ?>"
                               class="btn btn-sm btn-outline-primary">
                                 <i class="fas fa-eye"></i>

                                View

                            </a>

                        </td>

                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

<?php else: ?>

<div class="alert alert-warning text-center p-5">

    <i class="fas fa-box-open fa-4x mb-3"></i>

    <h4>No Orders Found</h4>

    <p>You have not placed any order yet.</p>

    <a href="shop.php" class="btn btn-primary">

        <i class="fas fa-store"></i>

        Start Shopping

    </a>

</div>

<?php endif; ?>
<hr class="mt-4">

<div class="text-center mt-3">

    <a href="shop.php" class="btn btn-success">

        <i class="fas fa-store"></i>

        Continue Shopping

    </a>

</div>

</div>
<!-- End Content -->

</div>
<!-- End Row -->

</div>
<!-- End Container -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>