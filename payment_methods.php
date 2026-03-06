<?php
include 'header.php';
requireLogin();

$orderId = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

if ($orderId <= 0) redirect('index.php');

// Fetch order details for the summary
try {
    $stmt = $pdo->prepare("SELECT total FROM orders WHERE id = ? AND buyer_id = ?");
    $stmt->execute([$orderId, $_SESSION['user_id']]);
    $order = $stmt->fetch();
    
    if (!$order) redirect('index.php');
} catch (PDOException $e) {
    redirect('index.php');
}
?>

<div class="py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 animate-fadeInUp">
            <div class="glass-card">
                <div class="text-center mb-5">
                    <div class="display-4 text-primary mb-3">
                        <i class="bi bi-wallet2"></i>
                    </div>
                    <h2>Payment Methods</h2>
                    <p class="text-white-50">Select how you would like to pay for your order #<?php echo $orderId; ?></p>
                </div>

                <div class="payment-options d-grid gap-3 mb-5">
                    <!-- Cash on Delivery (Already Selected) -->
                    <div class="form-check glass-card-static p-4 border border-primary border-opacity-50 shadow-sm" style="cursor: pointer;">
                        <input class="form-check-input ms-0 me-3" type="radio" name="payment_choice" id="pay_cod" checked>
                        <label class="form-check-label d-flex align-items-center gap-3 w-100" for="pay_cod">
                            <i class="bi bi-cash-stack fs-2 text-success"></i>
                            <div class="flex-grow-1">
                                <div class="fw-bold fs-5">Cash on Delivery</div>
                                <div class="text-white-50">Pay in cash when your order is delivered to your doorstep.</div>
                            </div>
                            <div class="text-primary fs-4"><i class="bi bi-check-circle-fill"></i></div>
                        </label>
                    </div>

                    <!-- Credit Card (Design only) -->
                    <div class="form-check glass-card-static p-4 border border-white border-opacity-10 opacity-75" style="cursor: not-allowed;">
                        <input class="form-check-input ms-0 me-3" type="radio" name="payment_choice" id="pay_card" disabled>
                        <label class="form-check-label d-flex align-items-center gap-3 w-100" for="pay_card">
                            <i class="bi bi-credit-card-2-front fs-2 text-info"></i>
                            <div class="flex-grow-1">
                                <div class="fw-bold fs-5">Credit / Debit Card</div>
                                <div class="text-white-50">Pay securely with Visa, Mastercard or Meeza. <span class="badge bg-primary ms-2">Coming Soon</span></div>
                            </div>
                        </label>
                    </div>

                    <!-- Wallet (Design only) -->
                    <div class="form-check glass-card-static p-4 border border-white border-opacity-10 opacity-75" style="cursor: not-allowed;">
                        <input class="form-check-input ms-0 me-3" type="radio" name="payment_choice" id="pay_wallet" disabled>
                        <label class="form-check-label d-flex align-items-center gap-3 w-100" for="pay_wallet">
                            <i class="bi bi-phone-vibrate fs-2 text-warning"></i>
                            <div class="flex-grow-1">
                                <div class="fw-bold fs-5">Digital Wallets</div>
                                <div class="text-white-50">Vodafone Cash, InstaPay or Fawry. <span class="badge bg-primary ms-2">Coming Soon</span></div>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="p-4 bg-secondary bg-opacity-25 rounded-lg mb-4 text-center">
                    <span class="text-white-50">Total Payable Amount:</span>
                    <h3 class="mb-0 text-accent"><?php echo number_format($order['total'], 2); ?> <small>EGP</small></h3>
                </div>

                <a href="order_success.php?id=<?php echo $orderId; ?>" class="btn btn-primary btn-lg w-100 py-3 mb-3">
                    Continue with Selected Method <i class="bi bi-chevron-right ms-2"></i>
                </a>
                
                <div class="text-center">
                    <a href="my_orders.php" class="text-white-50 small text-decoration-none">Pay later? View in My Orders</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
