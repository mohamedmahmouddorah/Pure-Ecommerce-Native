<?php
include 'header.php';

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($product_id <= 0) {
    redirect('index.php');
}

try {
    $stmt = $pdo->prepare("SELECT p.*, c.name as category_name, u.username as seller_name, u.phone as seller_phone 
                          FROM products p 
                          JOIN categories c ON p.category_id = c.id 
                          JOIN users u ON p.seller_id = u.id 
                          WHERE p.id = ? AND p.is_active = 1");
    $stmt->execute([$product_id]);
    $p = $stmt->fetch();

    if (!$p) {
        redirect('index.php');
    }

    // Fetch related products (same category)
    $relStmt = $pdo->prepare("SELECT * FROM products WHERE category_id = ? AND id != ? AND is_active = 1 LIMIT 4");
    $relStmt->execute([$p['category_id'], $p['id']]);
    $related = $relStmt->fetchAll();

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>

<div class="py-5">
    <div class="row g-5">
        <!-- Product Image -->
        <div class="col-lg-6 animate-fadeIn">
            <div class="product-detail-image">
                <?php if ($p['image']): ?>
                    <img src="uploads/<?php echo $p['image']; ?>" alt="<?php echo sanitize($p['name']); ?>" class="img-fluid">
                <?php else: ?>
                    <img src="https://via.placeholder.com/600x600/1e293b/f8fafc?text=No+Image" alt="No Image" class="img-fluid">
                <?php endif; ?>
            </div>
        </div>

        <!-- Product Details -->
        <div class="col-lg-6 animate-fadeInUp">
            <div class="product-detail-info pb-4 border-bottom border-white opacity-10">
                <nav aria-label="breadcrumb" class="mb-3">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="index.php">Shop</a></li>
                        <li class="breadcrumb-item"><a href="index.php?category=<?php echo $p['category_id']; ?>"><?php echo sanitize($p['category_name']); ?></a></li>
                        <li class="breadcrumb-item active text-white-50" aria-current="page"><?php echo sanitize($p['name']); ?></li>
                    </ol>
                </nav>

                <h1 class="mb-3"><?php echo sanitize($p['name']); ?></h1>
                
                <div class="product-detail-price mb-4">
                    <?php echo number_format($p['price'], 2); ?> <small>EGP</small>
                </div>

                <div class="product-meta mb-4">
                    <div class="meta-item">
                        <i class="bi bi-person"></i> Seller: <strong><?php echo sanitize($p['seller_name']); ?></strong>
                    </div>
                    <?php if ($p['stock'] > 0): ?>
                        <div class="meta-item">
                            <i class="bi bi-check-circle-fill text-success"></i> <?php echo $p['stock']; ?> items in stock
                        </div>
                    <?php else: ?>
                        <div class="meta-item">
                            <i class="bi bi-x-circle-fill text-danger"></i> Out of stock
                        </div>
                    <?php endif; ?>
                    <div class="meta-item border-start border-white ps-3">
                        <i class="bi bi-calendar3"></i> Posted: <?php echo date('M d, Y', strtotime($p['created_at'])); ?>
                    </div>
                </div>

                <div class="mb-4">
                    <h5 class="text-white-50 mb-2">Description</h5>
                    <p class="text-secondary"><?php echo nl2br(sanitize($p['description'])); ?></p>
                </div>

                <?php if ($p['stock'] > 0): ?>
                <form action="cart_logic.php" method="POST" class="mt-5">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
                    <input type="hidden" name="redirect" value="product.php?id=<?php echo $p['id']; ?>">
                    
                    <div class="d-flex align-items-center gap-3">
                        <div class="qty-input-group">
                            <button type="button" class="btn" onclick="decrement()">-</button>
                            <input type="number" name="quantity" id="qtyBox" value="1" min="1" max="<?php echo $p['stock']; ?>">
                            <button type="button" class="btn" onclick="increment()">+</button>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg flex-grow-1 py-3 px-4">
                            <i class="bi bi-cart-plus-fill fs-5"></i> Add to Cart
                        </button>
                    </div>
                </form>
                <?php else: ?>
                <div class="alert alert-danger mt-5">
                    <i class="bi bi-info-circle me-2"></i> This product is currently unavailable.
                </div>
                <?php endif; ?>
                
                <div class="mt-4 pt-4 border-top border-white opacity-10">
                    <p class="mb-2 text-white-50 small">Need help? Contact the seller:</p>
                    <a href="tel:<?php echo $p['seller_phone']; ?>" class="btn btn-outline-light btn-sm">
                        <i class="bi bi-telephone me-2"></i> <?php echo $p['seller_phone']; ?>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    <?php if (!empty($related)): ?>
    <div class="mt-5 pt-5 animate-fadeIn">
        <h3 class="mb-4 d-flex align-items-center gap-2">
            <i class="bi bi-stars text-warning"></i> You Might Also Like
        </h3>
        <div class="row g-4">
            <?php foreach ($related as $rp): ?>
                <div class="col-6 col-md-3">
                    <div class="product-card">
                        <div class="product-image-wrapper">
                            <?php if ($rp['image']): ?>
                                <img src="uploads/<?php echo $rp['image']; ?>" alt="<?php echo sanitize($rp['name']); ?>">
                            <?php else: ?>
                                <img src="https://via.placeholder.com/400x300/1e293b/f8fafc?text=No+Image" alt="No Image">
                            <?php endif; ?>
                        </div>
                        <div class="product-body">
                            <h6 class="product-name text-truncate">
                                <a href="product.php?id=<?php echo $rp['id']; ?>"><?php echo sanitize($rp['name']); ?></a>
                            </h6>
                            <div class="product-price fs-6">
                                <?php echo number_format($rp['price'], 2); ?> <small>EGP</small>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<script>
const qtyBox = document.getElementById('qtyBox');
const maxStock = <?php echo $p['stock']; ?>;

function increment() {
    if (parseInt(qtyBox.value) < maxStock) {
        qtyBox.value = parseInt(qtyBox.value) + 1;
    }
}

function decrement() {
    if (parseInt(qtyBox.value) > 1) {
        qtyBox.value = parseInt(qtyBox.value) - 1;
    }
}
</script>

<?php include 'footer.php'; ?>
