<?php
require_once 'config.php';
require_once 'functions.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    requireLogin();

    $action = isset($_POST['action']) ? $_POST['action'] : '';
    $productId = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
    $qty = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
    $redirect = isset($_POST['redirect']) ? $_POST['redirect'] : 'cart.php';

    if ($productId > 0) {
        switch ($action) {
            case 'add':
                addToCart($productId, $qty);
                break;
            case 'remove':
                removeFromCart($productId);
                break;
            case 'update':
                updateCartQty($productId, $qty);
                break;
            case 'clear':
                clearCart();
                break;
        }
    }

    redirect($redirect);
} else {
    redirect('cart.php');
}
?>
