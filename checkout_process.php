<?php

session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'customer') {
    header("Location: ../login.php");
    exit();
}

require_once "../config/database.php";

$db = getDB();

$customer_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] != "POST") {
    header("Location: cart.php");
    exit();
}

$shipping_address = trim($_POST['shipping_address']);
$payment_method   = trim($_POST['payment_method']);

if (empty($shipping_address) || empty($payment_method)) {
    header("Location: checkout.php?error=Please fill all fields");
    exit();
}

/*=================================
    GET CART ITEMS
=================================*/

$cart = $db->prepare("
SELECT
    cart.*,
    products.name,
    products.price,
    products.stock
FROM cart
INNER JOIN products
ON cart.product_id = products.id
WHERE cart.customer_id = ?
");

$cart->execute([$customer_id]);

$cartItems = $cart->fetchAll(PDO::FETCH_ASSOC);

if (count($cartItems) == 0) {
    header("Location: cart.php");
    exit();
}

/*=================================
    CALCULATE TOTAL
=================================*/

$total = 0;

foreach ($cartItems as $item) {
    $total += $item['price'] * $item['quantity'];
}

$order_number = "ORD" . time();

/*=================================
    START TRANSACTION
=================================*/

try {

    $db->beginTransaction();
        /*=================================
        INSERT ORDER
    =================================*/

    $insertOrder = $db->prepare("
        INSERT INTO orders
        (
            order_number,
            customer_id,
            total_amount,
            discount_amount,
            final_amount,
            status,
            payment_status,
            payment_method,
            shipping_address
        )
        VALUES
        (
            ?,
            ?,
            ?,
            0,
            ?,
            'pending',
            'pending',
            ?,
            ?
        )
    ");

    $insertOrder->execute([
        $order_number,
        $customer_id,
        $total,
        $total,
        $payment_method,
        $shipping_address
    ]);

    $order_id = $db->lastInsertId();


    /*=================================
        INSERT ORDER ITEMS
    =================================*/

    $insertItem = $db->prepare("
        INSERT INTO order_items
        (
            order_id,
            product_id,
            quantity,
            price,
            total
        )
        VALUES
        (
            ?,
            ?,
            ?,
            ?,
            ?
        )
    ");


    /*=================================
        UPDATE PRODUCT STOCK
    =================================*/

    $updateStock = $db->prepare("
        UPDATE products
        SET stock = stock - ?
        WHERE id = ?
    ");


    foreach ($cartItems as $item) {

        $lineTotal = $item['price'] * $item['quantity'];

        $insertItem->execute([
            $order_id,
            $item['product_id'],
            $item['quantity'],
            $item['price'],
            $lineTotal
        ]);

        $updateStock->execute([
            $item['quantity'],
            $item['product_id']
        ]);
    }


    /*=================================
        CLEAR CART
    =================================*/

    $clearCart = $db->prepare("
        DELETE FROM cart
        WHERE customer_id = ?
    ");

    $clearCart->execute([$customer_id]);
        /*=================================
        COMMIT TRANSACTION
    =================================*/

    $db->commit();

    header("Location: my_orders.php?success=order_placed");
    exit();

} catch (PDOException $e) {

    // Rollback only if transaction is active
    if ($db->inTransaction()) {
        $db->rollBack();
    }

    die("Database Error: " . $e->getMessage());

} catch (Exception $e) {

    if ($db->inTransaction()) {
        $db->rollBack();
    }

    die("Error: " . $e->getMessage());
}
?>