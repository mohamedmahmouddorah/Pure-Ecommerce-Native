<?php
include 'header.php';

$category_id = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';

try {
    // Fetch categories
    $catStmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
    $categories = $catStmt->fetchAll();

    // Build product query
    $query = "SELECT p.*, c.name as category_name, u.username as seller_name 
              FROM products p 
              JOIN categories c ON p.category_id = c.id 
              JOIN users u ON p.seller_id = u.id 
              WHERE p.is_active = 1";
    $params = [];

    if ($category_id > 0) {
        $query .= " AND p.category_id = ?";
        $params[] = $category_id;
    }

    if (!empty($search)) {
        $query .= " AND (p.name LIKE ? OR p.description LIKE ?)";
        $params[] = "%$search%";
        $params[] = "%$search%";
    }

    $query .= " ORDER BY p.created_at DESC";
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $products = $stmt->fetchAll();

} catch (PDOException $e) {
    echo "Query error: " . $e->getMessage();
}
?>

<!-- Hero Section -->
<section class="hero-section animate-fadeIn">
    <div class="container">
        <h1>Premium Quality Products</h1>
        <p>Discover the best deals from verified sellers. Secure, fast, and elegant.</p>
        
        <div class="search-wrapper mb-4">
            <form action="index.php" method="GET">
                <i class="bi bi-search search-icon"></i>
                <input type="text" name="search" class="form-control" placeholder="Search products..." value="<?php echo sanitize($search); ?>">
                <button type="submit" class="btn-search">
                    <i class="bi bi-arrow-right"></i>
                </button>
            </form>
        </div>

        <ul class="category-pills">
            <li><a href="index.php" class="pill <?php echo $category_id == 0 ? 'active' : ''; ?>">All Products</a></li>
            <?php foreach ($categories as $cat): ?>
                <li>
                    <a href="index.php?category=<?php echo $cat['id']; ?>" class="pill <?php echo $category_id == $cat['id'] ? 'active' : ''; ?>">
                        <i class="bi <?php echo $cat['icon']; ?> me-1"></i> <?php echo sanitize($cat['name']); ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<!-- Product Grid -->
<section class="mb-5 py-3">
    <div class="row g-4">
        <?php if (empty($products)): ?>
            <div class="col-12 text-center py-5 empty-state animate-fadeIn">
                <i class="bi bi-inbox empty-icon"></i>
                <h4>No products found</h4>
                <p>Try changing your search or category filter.</p>
                <a href="index.php" class="btn btn-outline-primary">Browse All Products</a>
            </div>
        <?php else: ?>
            <?php foreach ($products as $p): ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="product-card">
                        <div class="product-image-wrapper">
                            <?php if ($p['image']): ?>
                                <img src="uploads/<?php echo $p['image']; ?>" alt="<?php echo sanitize($p['name']); ?>">
                            <?php else: ?>
                                <img src="https://via.placeholder.com/400x300/1e293b/f8fafc?text=No+Image" alt="No Image">
                            <?php endif; ?>
                            
                            <?php 
                                $isRecentlyAdded = (strtotime($p['created_at']) > strtotime('-7 days'));
                                if ($isRecentlyAdded): 
                            ?>
                                <span class="product-badge badge-new">NEW</span>
                            <?php endif; ?>
                        </div>
                        <div class="product-body">
                            <span class="product-category"><?php echo sanitize($p['category_name']); ?></span>
                            <h5 class="product-name">
                                <a href="product.php?id=<?php echo $p['id']; ?>"><?php echo sanitize($p['name']); ?></a>
                            </h5>
                            <p class="product-seller">By <span class="text-white-50"><?php echo sanitize($p['seller_name']); ?></span></p>
                            
                            <div class="product-footer">
                                <div class="product-price">
                                    <?php echo number_format($p['price'], 2); ?> <small>EGP</small>
                                </div>
                                <form action="cart_logic.php" method="POST" class="d-inline">
                                    <input type="hidden" name="action" value="add">
                                    <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">
                                    <input type="hidden" name="redirect" value="index.php">
                                    <button type="submit" class="btn btn-cart" title="Add to Cart">
                                        <i class="bi bi-cart-plus"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<?php include 'footer.php'; ?>
