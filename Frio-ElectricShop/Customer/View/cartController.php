<?php

session_start();

// Add product to cart using AJAX
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {

    if ($_POST['action'] == 'add') {

        $pName = $_POST['name'];
        $pPrice = (float)$_POST['price'];
        $pImage = $_POST['image'];

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        if (isset($_SESSION['cart'][$pName])) {

            $_SESSION['cart'][$pName]['qty'] += 1;

        } else {

            $_SESSION['cart'][$pName] = [
                'name' => $pName,
                'price' => $pPrice,
                'image' => $pImage,
                'qty' => 1
            ];

        }

        $cartCount = 0;

        foreach ($_SESSION['cart'] as $item) {
            $cartCount += $item['qty'];
        }

        echo $cartCount;
        exit();
    }
}


// Increase quantity
if (isset($_GET['add_one'])) {

    $itemKey = $_GET['add_one'];

    if (isset($_SESSION['cart'][$itemKey])) {
        $_SESSION['cart'][$itemKey]['qty'] += 1;
    }

    header("Location: ../View/cart.php");
    exit();
}


// Decrease quantity
if (isset($_GET['remove'])) {

    $itemKey = $_GET['remove'];

    if (isset($_SESSION['cart'][$itemKey])) {

        if ($_SESSION['cart'][$itemKey]['qty'] > 1) {

            $_SESSION['cart'][$itemKey]['qty'] -= 1;

        } else {

            unset($_SESSION['cart'][$itemKey]);

        }

    }

    header("Location: ../View/cart.php");
    exit();
}


// Delete complete product
if (isset($_GET['delete_full'])) {

    $itemKey = $_GET['delete_full'];

    if (isset($_SESSION['cart'][$itemKey])) {
        unset($_SESSION['cart'][$itemKey]);
    }

    header("Location: ../View/cart.php");
    exit();
}


// Clear entire cart
if (isset($_GET['clear'])) {

    unset($_SESSION['cart']);

    header("Location: ../View/cart.php");
    exit();
}

?>
