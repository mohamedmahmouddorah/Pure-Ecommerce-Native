<?php
include 'header.php';
requireLogin();

$orderId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($orderId <= 0) redirect('index.php');
?>

<div class="py-5 text-center animate-fadeInUp">
    <div class="glass-card py-5 mx-auto" style="max-width: 600px;">
        <div class="mb-4">
            <i class="bi bi-check-circle-fill text-success" style="font-size: 5rem;"></i>
        </div>
        <h2 class="mb-3">Thank You!</h2>
        <h4 class="mb-4 text-white-50">Order #<?php echo $orderId; ?> Places Successfully</h4>
        <p class="mb-5 text-secondary px-4">
            We've received your order. Our sellers will start processing it immediately. 
            You will receive a confirmation call from our delivery team soon.
        </p>
        
        <div class="d-flex flex-wrap justify-content-center gap-3">
            <a href="index.php" class="btn btn-primary btn-lg px-5">Continue Shopping</a>
            <a href="my_orders.php" class="btn btn-outline-light btn-lg px-5">My Orders</a>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
