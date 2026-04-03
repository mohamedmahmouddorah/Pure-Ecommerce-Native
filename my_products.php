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

<style>
    .glass-card {
        background: rgba(255, 255, 255, 0.05) !important;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }
    .table { color: white !important; }
    .text-bright { color: #ffffff !important; font-weight: 600; }
    .table-responsive {
        border-radius: 15px;
        overflow-x: auto; 
    }
</style>

<div class="py-5">
    <div class="d-flex align-items-center justify-content-between mb-5 animate-fadeIn">
        <div>
            <h2 class="text-white"><i class="bi bi-grid me-2 text-primary"></i> My Shop Dashboard</h2>
            <p class="text-white-50">Manage your product listings and view sales stats.</p>
        </div>
        <a href="add_product.php" class="btn btn-primary btn-lg"><i class="bi bi-plus-lg me-1"></i> Add New Product</a>
    </div>

    <?php if (empty($products)): ?>
        <div class="glass-card text-center py-5 animate-fadeInUp">
            <i class="bi bi-shop fs-1 opacity-20 mb-3 text-white"></i>
            <h4 class="text-white">No products listed yet</h4>
            <p class="text-white-50">Start selling today by listing your first product.</p>
            <a href="add_product.php" class="btn btn-primary mt-3">Add My First Product</a>
        </div>
    <?php else: ?>
        <div class="glass-card p-0 overflow-hidden animate-fadeInUp">
            <div class="table-responsive">
                <table class="table mb-0 align-middle" style="min-width: 800px;"> 
                    <thead>
                        <tr class="text-white-50">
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
                                             class="rounded" style="width: 50px; height: 50px; object-fit: cover; border: 1px solid rgba(255,255,255,0.1);">
                                        <div class="fw-bold fs-sm"><?php echo sanitize($p['name']); ?></div>
                                    </div>
                                </td>
                                <td><span class="badge bg-info bg-opacity-25 text-info border border-info border-opacity-25"><?php echo sanitize($p['category_name']); ?></span></td>
                                <td class="fw-bold fs-sm"><?php echo number_format($p['price'], 2); ?> <small>EGP</small></td>
                                <td>
                                    <?php if ($p['stock'] <= 5): ?>
                                        <span class="text-danger fw-bold"><i class="bi bi-exclamation-triangle me-1"></i><?php echo $p['stock']; ?></span>
                                    <?php else: ?>
                                        <span class="fw-bold fs-sm"><?php echo $p['stock']; ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-bold fs-sm"><?php echo $p['sales_count']; ?> units</td>
                                <td>
                                    <?php if ($p['is_active']): ?>
                                        <span class="badge rounded-pill bg-success bg-opacity-25 text-success border border-success border-opacity-25">Active</span>
                                    <?php else: ?>
                                        <span class="badge rounded-pill bg-danger bg-opacity-25 text-danger border border-danger border-opacity-25">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td class="pe-4 text-end">
                                    <div class="btn-group gap-2">
                                        <a href="edit_product.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-outline-info" title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <a href="delete_product.php?id=<?php echo $p['id']; ?>" class="btn btn-sm btn-outline-danger" title="Delete" 
                                           onclick="return confirm('Are you sure?')">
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