<?php

session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'customer') {

    header("Location: ../login.php");
    exit();

}

require_once "../config/database.php";

$db = getDB();

$customer_id = $_SESSION['user_id'];


/*=========================================
    ADD PRODUCT TO CART
=========================================*/

if (isset($_GET['action']) && $_GET['action'] == "add") {

    $product_id = intval($_GET['id']);

    // Check product exists

    $checkProduct = $db->prepare("

        SELECT id, stock

        FROM products

        WHERE id=?
        AND status='active'

    ");

    $checkProduct->execute([$product_id]);

    if ($checkProduct->rowCount() == 0) {

        header("Location: shop.php?error=Product not found");
        exit();

    }

    $product = $checkProduct->fetch(PDO::FETCH_ASSOC);

    if ($product['stock'] <= 0) {

        header("Location: shop.php?error=Out of Stock");
        exit();

    }

    // Check if already in cart

    $checkCart = $db->prepare("

        SELECT id, quantity

        FROM cart

        WHERE customer_id=?
        AND product_id=?

    ");

    $checkCart->execute([$customer_id, $product_id]);
        if ($checkCart->rowCount() > 0) {

        // Product already exists in cart

        $cart = $checkCart->fetch(PDO::FETCH_ASSOC);

        $newQty = $cart['quantity'] + 1;

        if ($newQty > $product['stock']) {

            $newQty = $product['stock'];

        }

        $update = $db->prepare("

            UPDATE cart

            SET quantity=?

            WHERE id=?

        ");

        $update->execute([

            $newQty,
            $cart['id']

        ]);

    } else {

        // Insert new product into cart

        $insert = $db->prepare("

            INSERT INTO cart
            (
                customer_id,
                product_id,
                quantity
            )

            VALUES
            (
                ?,
                ?,
                1
            )

        ");

        $insert->execute([

            $customer_id,
            $product_id

        ]);

    }

    header("Location: cart.php?success=added");
    exit();

}
/*=========================================
    UPDATE CART QUANTITY
=========================================*/

if (isset($_POST['update_cart'])) {

    $cart_id  = intval($_POST['cart_id']);
    $quantity = intval($_POST['quantity']);

    if ($quantity < 1) {
        $quantity = 1;
    }

    $update = $db->prepare("
        UPDATE cart
        SET quantity=?
        WHERE id=?
        AND customer_id=?
    ");

    $update->execute([
        $quantity,
        $cart_id,
        $customer_id
    ]);

    header("Location: cart.php?success=updated");
    exit();

}


/*=========================================
    REMOVE PRODUCT FROM CART
=========================================*/

if (isset($_GET['remove'])) {

    $cart_id = intval($_GET['remove']);

    $delete = $db->prepare("
        DELETE FROM cart
        WHERE id=?
        AND customer_id=?
    ");

    $delete->execute([
        $cart_id,
        $customer_id
    ]);

    header("Location: cart.php?success=removed");
    exit();

}


/*=========================================
    DEFAULT REDIRECT
=========================================*/

header("Location: cart.php");
exit();

?>