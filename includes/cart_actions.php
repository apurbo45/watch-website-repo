<?php
// includes/cart_actions.php
require_once '../config/db.php';
require_once 'functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    // Initialize cart if not exists
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if ($action === 'add') {
        $product_id = $_POST['product_id'];
        $quantity = (int)($_POST['quantity'] ?? 1);
        
        if ($quantity < 1) $quantity = 1;

        if (isLoadingProductInCart($product_id)) {
            $_SESSION['cart'][$product_id] += $quantity;
        } else {
            $_SESSION['cart'][$product_id] = $quantity;
        }
        
        setFlashMessage('success', 'Product added to cart!');
        redirect('../cart.php'); // Or stay on page
    } elseif ($action === 'update') {
        $product_id = $_POST['product_id'];
        $quantity = (int)$_POST['quantity'];
        
        if ($quantity > 0) {
            $_SESSION['cart'][$product_id] = $quantity;
            setFlashMessage('success', 'Cart updated.');
        } else {
            unset($_SESSION['cart'][$product_id]);
            setFlashMessage('info', 'Item removed from cart.');
        }
        redirect('../cart.php');
    } elseif ($action === 'remove') {
        $product_id = $_POST['product_id'];
        unset($_SESSION['cart'][$product_id]);
        setFlashMessage('info', 'Item removed from cart.');
        redirect('../cart.php');
    }
} else {
    redirect('../index.php');
}

function isLoadingProductInCart($id) {
    return isset($_SESSION['cart'][$id]);
}
?>
