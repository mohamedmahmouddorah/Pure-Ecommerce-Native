<?php
include 'header.php';
requireSeller(); // Protect page

try {
    $stmt = $pdo->prepare("SELECT p.*, c.name as category_name, 
                          (SELECT COUNT(*) FROM order_items WHERE product_id = p.id) as sales_count
                          FROM products p 
                          JOIN categories c ON p.category_id = c.id 
                          WHERE p.seller_id = ? 
                          ORDER BY p.created_at DESC");
    $stmt->execute([$_SESSION['user_id']]);
    $products = $stmt->fetchAll();
} catch (PDOException $e) {
    echo "Error fetching products.";
}
?>

<div class="py-5">
    <div class="d-flex align-items-center justify-content-between mb-5 animate-fadeIn">
        <div>
            <h2><i class="bi bi-grid me-2 text-primary"></i> My Shop Dashboard</h2>
            <p class="text-white-50">Manage your product listings and view sales stats.</p>
        </div>
        <a href="add_product.php" class="btn btn-primary btn-lg"><i class="bi bi-plus-lg me-1"></i> Add New Product</a>
    </div>

    <?php if (empty($products)): ?>
        <div class="glass-card text-center py-5 animate-fadeInUp">
            <i class="bi bi-shop fs-1 opacity-20 mb-3"></i>
            <h4>No products listed yet</h4>
            <p class="text-white-50">Start selling today by listing your first product.</p>
            <a href="add_product.php" class="btn btn-primary mt-3">Add My First Product</a>
        </div>
    <?php else: ?>
        <div class="glass-card p-0 overflow-hidden animate-fadeInUp">
            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead>
                        <tr>
                            <th class="ps-4">Product</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Sales</th>
                            <th>Status</th>
                            <th class="pe-4 text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $p): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="<?php echo $p['image'] ? 'uploads/'.$p['image'] : 'https://via.placeholder.com/60'; ?>" 
                                             class="rounded" style="width: 50px; height: 50px; object-fit: cover;">
                                        <div class="fw-bold fs-sm"><?php echo sanitize($p['name']); ?></div>
                                    </div>
                                </td>
                                <td><span class="badge bg-secondary bg-opacity-50"><?php echo sanitize($p['category_name']); ?></span></td>
                                <td class="fw-medium"><?php echo number_format($p['price'], 2); ?> <small>EGP</small></td>
                                <td>
                                    <?php if ($p['stock'] <= 5): ?>
                                        <span class="text-danger fw-bold"><i class="bi bi-exclamation-triangle me-1"></i><?php echo $p['stock']; ?></span>
                                    <?php else: ?>
                                        <span class="text-white-50"><?php echo $p['stock']; ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-white-50"><?php echo $p['sales_count']; ?> units</td>
                                <td>
                                    <?php if ($p['is_active']): ?>
                                        <span class="badge rounded-pill bg-success bg-opacity-25 text-success">Active</span>
                                    <?php else: ?>
                                        <span class="badge rounded-pill bg-danger bg-opacity-25 text-danger">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td class="pe-4 text-end">
                                    <div class="btn-group">
                                        <a href="edit_product.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-outline-light p-2" title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <a href="delete_product.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-outline-danger p-2" title="Delete" 
                                           onclick="return confirm('Are you sure? This will permanently delete the product.')">
                                            <i class="bi bi-trash3"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>
