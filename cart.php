<?php
include 'header.php';

$cartData = getCartWithDetails($pdo);
$items = $cartData['items'];
$total = $cartData['total'];
?>

<div class="py-5">
    <div class="d-flex align-items-center justify-content-between mb-5 animate-fadeIn">
        <h2 class="mb-0"><i class="bi bi-cart3 me-2 text-primary"></i> Shopping Cart</h2>
        <a href="index.php" class="btn btn-outline-light btn-sm"><i class="bi bi-arrow-left me-1"></i> Continue Shopping</a>
    </div>

    <?php if (empty($items)): ?>
        <div class="glass-card text-center py-5 animate-fadeInUp">
            <div class="empty-state">
                <i class="bi bi-cart-x empty-icon mb-4 float-3d-icon" style="font-size: 5rem; opacity: 0.2;"></i>
                <h4 class="mb-3">Your cart is empty</h4>
                <p class="mb-4 text-white-50">Looks like you haven't added anything to your cart yet.</p>
                <a href="index.php" class="btn btn-primary btn-lg">Start Shopping Now</a>
            </div>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <!-- Items List -->
            <div class="col-lg-8 animate-fadeInUp">
                <div class="glass-card-static p-0 overflow-hidden">
                    <div class="table-responsive">
                        <table class="table mb-0 align-middle">
                            <thead class="text-white-50">
                                <tr>
                                    <th class="ps-4">Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Subtotal</th>
                                    <th class="pe-4"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items as $item): $p = $item['product']; ?>
                                    <tr>
                                        <td class="ps-4">
                                            <div class="d-flex align-items-center gap-3">
                                                <img src="<?php echo $p['image'] ? 'uploads/'.$p['image'] : 'https://via.placeholder.com/80'; ?>" 
                                                     class="rounded" style="width: 60px; height: 60px; object-fit: cover;">
                                                <div>
                                                    <h6 class="mb-1 fw-bold"><?php echo sanitize($p['name']); ?></h6>
                                                    <span class="text-white-50 small">Seller: <?php echo sanitize($p['seller_name']); ?></span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="fw-medium"><?php echo number_format($p['price'], 2); ?></span> <small class="text-white-50">EGP</small>
                                        </td>
                                        <td>
                                            <form action="cart_logic.php" method="POST" class="d-inline">
                                                <input type="hidden" name="action" value="update">
                                                <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
                                                <div class="qty-input-group qty-input-group-sm bg-transparent border-0">
                                                    <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" 
                                                           min="1" max="<?php echo $p['stock']; ?>" 
                                                           class="form-control form-control-sm text-center bg-secondary border-0"
                                                           onchange="this.form.submit()" style="width: 60px;">
                                                </div>
                                            </form>
                                        </td>
                                        <td>
                                            <span class="text-accent fw-bold"><?php echo number_format($item['subtotal'], 2); ?></span> <small class="text-white-50">EGP</small>
                                        </td>
                                        <td class="pe-4 text-end">
                                            <form action="cart_logic.php" method="POST" class="d-inline">
                                                <input type="hidden" name="action" value="remove">
                                                <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
                                                <button type="submit" class="btn btn-sm text-danger-emphasis p-2" title="Remove">
                                                    <i class="bi bi-trash3 fs-5"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div class="mt-4 text-end">
                    <form action="cart_logic.php" method="POST" class="d-inline">
                        <input type="hidden" name="action" value="clear">
                        <input type="hidden" name="product_id" value="1"> <!-- ignored -->
                        <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Clear all items from your cart?')">
                            <i class="bi bi-cart-x me-1"></i> Clear Cart
                        </button>
                    </form>
                </div>
            </div>

            <!-- Summary Column -->
            <div class="col-lg-4 animate-fadeInUp" style="animation-delay: 0.1s;">
                <div class="glass-card h-100">
                    <h4 class="mb-4 border-bottom border-white opacity-10 pb-3">Order Summary</h4>
                    
                    <div class="d-flex justify-content-between mb-3 text-secondary">
                        <span>Items Subtotal:</span>
                        <span><?php echo number_format($total, 2); ?> <small>EGP</small></span>
                    </div>
                    <div class="d-flex justify-content-between mb-3 text-secondary">
                        <span>Shipping Estimate:</span>
                        <span class="text-success">Calculated next step</span>
                    </div>
                    
                    <hr class="border-white opacity-10 my-4">
                    
                    <div class="d-flex justify-content-between mb-4 align-items-end">
                        <h5 class="mb-0">Estimated Total:</h5>
                        <h4 class="mb-0 text-accent"><?php echo number_format($total, 2); ?> <small>EGP</small></h4>
                    </div>

                    <a href="checkout.php" class="btn btn-primary btn-lg w-100 py-3 mb-3">
                        Proceed to Checkout <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                    
                    <div class="text-center">
                        <small class="text-white-50"><i class="bi bi-shield-check me-1"></i> Secure Transaction Guarantee</small>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
