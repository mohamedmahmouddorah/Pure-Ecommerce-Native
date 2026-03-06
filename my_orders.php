<?php
include 'header.php';
requireLogin();

try {
    $stmt = $pdo->prepare("SELECT o.* FROM orders o WHERE o.buyer_id = ? ORDER BY o.created_at DESC");
    $stmt->execute([$_SESSION['user_id']]);
    $orders = $stmt->fetchAll();
} catch (PDOException $e) {
    echo "Error fetching orders.";
}
?>

<div class="py-5">
    <div class="mb-5 animate-fadeIn">
        <h2><i class="bi bi-box-seam me-2 text-primary"></i> My Orders</h2>
        <p class="text-white-50">Track your purchases and order status.</p>
    </div>

    <?php if (empty($orders)): ?>
        <div class="glass-card text-center py-5 animate-fadeInUp">
            <i class="bi bi-clipboard-x fs-1 opacity-20 mb-3"></i>
            <h4>No orders yet</h4>
            <p class="text-white-50">Start shopping and place your first order!</p>
            <a href="index.php" class="btn btn-primary mt-3">Browse Products</a>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($orders as $o): ?>
                <div class="col-12 animate-fadeInUp">
                    <div class="glass-card p-0 overflow-hidden">
                        <div class="p-4 bg-secondary bg-opacity-25 d-flex justify-content-between align-items-center flex-wrap gap-3">
                            <div>
                                <span class="text-white-50 small text-uppercase fw-bold">Order ID</span>
                                <h5 class="mb-0 fs-6">#<?php echo $o['id']; ?></h5>
                            </div>
                            <div>
                                <span class="text-white-50 small text-uppercase fw-bold">Date</span>
                                <h5 class="mb-0 fs-6"><?php echo date('M d, Y', strtotime($o['created_at'])); ?></h5>
                            </div>
                            <div>
                                <span class="text-white-50 small text-uppercase fw-bold">Total</span>
                                <h5 class="mb-0 fs-6 text-accent"><?php echo number_format($o['total'], 2); ?> EGP</h5>
                            </div>
                            <div>
                                <span class="status-badge status-<?php echo $o['status']; ?>">
                                    <i class="bi bi-circle-fill" style="font-size: 0.5rem"></i>
                                    <?php echo ucfirst($o['status']); ?>
                                </span>
                            </div>
                        </div>
                        
                        <div class="p-4 pt-0">
                            <!-- Items in this order -->
                            <?php
                            $itStmt = $pdo->prepare("SELECT oi.*, p.name, p.image FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
                            $itStmt->execute([$o['id']]);
                            $items = $itStmt->fetchAll();
                            ?>
                            <div class="table-responsive">
                                <table class="table mb-0">
                                    <tbody class="border-0">
                                        <?php foreach ($items as $item): ?>
                                            <tr>
                                                <td class="ps-0 border-0" style="width: 60px;">
                                                    <img src="<?php echo $item['image'] ? 'uploads/'.$item['image'] : 'https://via.placeholder.com/60'; ?>" 
                                                         class="rounded" style="width: 50px; height: 50px; object-fit: cover;">
                                                </td>
                                                <td class="border-0">
                                                    <div class="fw-bold"><?php echo sanitize($item['name']); ?></div>
                                                    <span class="text-white-50 small">Quantity: <?php echo $item['quantity']; ?></span>
                                                </td>
                                                <td class="text-end pe-0 border-0">
                                                    <span class="fw-medium"><?php echo number_format($item['price'] * $item['quantity'], 2); ?></span> <small>EGP</small>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                            
                            <div class="mt-3 pt-3 border-top border-white border-opacity-10 d-flex justify-content-between">
                                <span class="text-white-50 small">Shipping Address: <?php echo sanitize($o['shipping_address']); ?></span>
                                <span class="text-white-50 small">Payment: <?php echo str_replace('_', ' ', strtoupper($o['payment_method'])); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
