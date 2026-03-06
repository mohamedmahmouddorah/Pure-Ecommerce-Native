<?php
require_once 'config.php';
require_once 'functions.php';

requireLogin();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $phone = sanitize($_POST['phone']);
    $address = sanitize($_POST['address']);
    $notes = sanitize($_POST['notes']);
    $payment = sanitize($_POST['payment_method']);

    $cartData = getCartWithDetails($pdo);
    $items = $cartData['items'];
    $total = $cartData['total'];

    if (empty($items)) {
        redirect('cart.php');
    }

    try {
        $pdo->beginTransaction();

        // 1. Create Order
        $stmt = $pdo->prepare("INSERT INTO orders (buyer_id, total, status, payment_method, shipping_address, phone, notes) VALUES (?, ?, 'pending', ?, ?, ?, ?)");
        $stmt->execute([$_SESSION['user_id'], $total, $payment, $address, $phone, $notes]);
        $orderId = $pdo->lastInsertId();

        // 2. Add Order Items & Update Stock
        foreach ($items as $item) {
            $p = $item['product'];
            $qtyRequested = $item['quantity'];

            // Double check stock
            if ($p['stock'] < $qtyRequested) {
                throw new Exception("Stock error: " . $p['name'] . " only has " . $p['stock'] . " left.");
            }

            // Insert item
            $itemStmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            $itemStmt->execute([$orderId, $p['id'], $qtyRequested, $p['price']]);

            // Deduct stock
            $stockStmt = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
            $stockStmt->execute([$qtyRequested, $p['id']]);
        }

        $pdo->commit();
        
        // Clear cart
        clearCart();
        
        redirect("order_success.php?id=$orderId");

    } catch (Exception $e) {
        $pdo->rollBack();
        die("Transaction failed: " . $e->getMessage());
    }
} else {
    redirect('checkout.php');
}
?>
