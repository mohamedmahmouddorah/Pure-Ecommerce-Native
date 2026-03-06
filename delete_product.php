<?php
require_once 'config.php';
require_once 'functions.php';

requireSeller();

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($product_id > 0) {
    try {
        // Verify ownership OR Admin
        $stmt = $pdo->prepare("SELECT image FROM products WHERE id = ? AND (seller_id = ? OR ? = 'admin')");
        $stmt->execute([$product_id, $_SESSION['user_id'], $_SESSION['role']]);
        $p = $stmt->fetch();

        if ($p) {
            deleteProductImage($p['image']);
            
            $delStmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
            $delStmt->execute([$product_id]);
            
            redirect('my_products.php?success=deleted');
        } else {
            redirect('my_products.php?error=unauthorized');
        }
    } catch (PDOException $e) {
        redirect('my_products.php?error=db');
    }
} else {
    redirect('my_products.php');
}
?>
