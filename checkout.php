<?php
include 'header.php';
requireLogin();

$cartData = getCartWithDetails($pdo);
$items = $cartData['items'];
$total = $cartData['total'];

if (empty($items)) {
    redirect('cart.php');
}

// Pre-fill phone if available in session
$userPhone = "";
try {
    $stmt = $pdo->prepare("SELECT phone FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    $userPhone = $user['phone'] ?? "";
} catch (PDOException $e) {}
?>

<div class="py-5">
    <div class="mb-5 animate-fadeIn">
        <h2 class="mb-2">Checkout</h2>
        <p class="text-white-50">Complete your shipping details to place your order.</p>
    </div>

    <form action="process_checkout.php" method="POST">
        <div class="row g-4">
            <!-- Shipping Info -->
            <div class="col-lg-7 animate-fadeInUp">
                <div class="glass-card mb-4">
                    <h4 class="mb-4 d-flex align-items-center gap-2">
                        <i class="bi bi-geo-alt text-primary"></i> Shipping Information
                    </h4>
                    
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label">Phone Number</label>
                            <div class="custom-input-wrapper">
                                <i class="bi bi-telephone custom-input-icon"></i>
                                <input type="text" class="form-control" name="phone" value="<?php echo sanitize($userPhone); ?>" required>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Shipping Address</label>
                            <textarea class="form-control" name="address" placeholder="Bldg No, Street, City..." required></textarea>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Order Notes (Optional)</label>
                            <textarea class="form-control" name="notes" placeholder="Delivery time, special instructions..."></textarea>
                        </div>
                    </div>
                </div>

                <div class="glass-card">
                    <h4 class="mb-4 d-flex align-items-center gap-2">
                        <i class="bi bi-credit-card text-primary"></i> Payment Method
                    </h4>
                    
                    <div class="payment-methods-grid d-flex flex-column gap-3 mb-2">
                        <!-- Cash on Delivery -->
                        <div class="form-check glass-card-static p-3 border-primary border-opacity-25" style="border: 1px solid rgba(59,130,246,0.3); cursor: pointer;">
                            <input class="form-check-input ms-0 me-3 mt-2" type="radio" name="payment_method" id="cod" value="cash_on_delivery" checked>
                            <label class="form-check-label d-flex align-items-center gap-3 w-100" for="cod" style="cursor: pointer;">
                                <i class="bi bi-cash-stack fs-3 text-success"></i>
                                <div>
                                    <div class="fw-bold fs-6">Cash on Delivery</div>
                                    <div class="small text-white-50">Pay when you receive your items.</div>
                                </div>
                            </label>
                        </div>

                        <!-- Credit Card -->
                        <div class="form-check glass-card-static p-3 border-white border-opacity-10" style="cursor: pointer;">
                            <input class="form-check-input ms-0 me-3 mt-2" type="radio" name="payment_method" id="visa" value="credit_card">
                            <label class="form-check-label d-flex align-items-center gap-3 w-100" for="visa" style="cursor: pointer;">
                                <i class="bi bi-credit-card-2-front fs-3 text-info"></i>
                                <div>
                                    <div class="fw-bold fs-6">Credit / Debit Card</div>
                                    <div class="small text-white-50">Pay securely with Visa or Mastercard.</div>
                                </div>
                            </label>
                        </div>

                        <!-- Digital Wallet -->
                        <div class="form-check glass-card-static p-3 border-white border-opacity-10" style="cursor: pointer;">
                            <input class="form-check-input ms-0 me-3 mt-2" type="radio" name="payment_method" id="wallet" value="digital_wallet">
                            <label class="form-check-label d-flex align-items-center gap-3 w-100" for="wallet" style="cursor: pointer;">
                                <i class="bi bi-phone-vibrate fs-3 text-warning"></i>
                                <div>
                                    <div class="fw-bold fs-6">Digital Wallet</div>
                                    <div class="small text-white-50">Vodafone Cash, InstaPay, etc.</div>
                                </div>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Summary Sidebar -->
            <div class="col-lg-5 animate-fadeInUp" style="animation-delay: 0.1s;">
                <div class="glass-card border-primary border-opacity-10 shadow-lg">
                    <h4 class="mb-4 border-bottom border-white opacity-10 pb-3">Your Order</h4>
                    
                    <div class="mb-4 pb-2 border-bottom border-white opacity-10">
                        <?php foreach ($items as $item): $p = $item['product']; ?>
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <img src="<?php echo $p['image'] ? 'uploads/'.$p['image'] : 'https://via.placeholder.com/80'; ?>" 
                                     class="rounded" style="width: 50px; height: 50px; object-fit: cover; flex-shrink: 0;">
                                <div class="flex-grow-1 min-width-0">
                                    <h6 class="mb-0 text-truncate fw-bold fs-sm"><?php echo sanitize($p['name']); ?></h6>
                                    <span class="text-white-50 small">Qty: <?php echo $item['quantity']; ?></span>
                                </div>
                                <div class="text-end">
                                    <div class="fw-medium"><?php echo number_format($item['subtotal'], 2); ?></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="d-flex justify-content-between mb-2 text-secondary">
                        <span>Items Total:</span>
                        <span><?php echo number_format($total, 2); ?> <small>EGP</small></span>
                    </div>
                    <div class="d-flex justify-content-between mb-4 text-success fw-medium">
                        <span>Shipping:</span>
                        <span>FREE</span>
                    </div>
                    
                    <div class="d-flex justify-content-between mb-4 align-items-end pt-3 border-top border-white border-opacity-10">
                        <h5 class="mb-0">Payable Total:</h5>
                        <h4 class="mb-0 text-accent"><?php echo number_format($total, 2); ?> <small>EGP</small></h4>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100 py-3 mb-3 shadow-sm">
                        Confirm & Place Order <i class="bi bi-check2-circle ms-2"></i>
                    </button>
                    
                    <div class="alert alert-info border-0 py-2 small mb-0 animate-fadeIn" style="animation-delay: 0.5s;">
                        <i class="bi bi-shield-lock me-2"></i> Secure checkout with encrypted data.
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>
