<?php
include 'header.php';
requireAdmin();

try {
    // Stats
    $totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    $totalProducts = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
    $totalOrders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
    $totalRevenue = $pdo->query("SELECT SUM(total) FROM orders WHERE status != 'cancelled'")->fetchColumn();

    // Recent Orders
    $recentOrders = $pdo->query("SELECT o.*, u.username as buyer_name FROM orders o JOIN users u ON o.buyer_id = u.id ORDER BY o.created_at DESC LIMIT 10")->fetchAll();

    // Users List
    $users = $pdo->query("SELECT * FROM users WHERE role != 'admin' ORDER BY created_at DESC")->fetchAll();

} catch (PDOException $e) {
    echo "Error loading admin stats.";
}

// Handle User Status Toggle via GET (Simple for this demo)
if (isset($_GET['toggle_user'])) {
    $uid = (int)$_GET['toggle_user'];
    $pdo->prepare("UPDATE users SET is_active = 1 - is_active WHERE id = ?")->execute([$uid]);
    redirect('admin.php');
}
?>

<div class="py-5">
    <div class="mb-5 animate-fadeIn">
        <h2 class="mb-2"><i class="bi bi-shield-lock me-2 text-primary"></i> Administrator Dashboard</h2>
        <p class="text-white-50">Global platform overview and user management.</p>
    </div>

    <!-- Stats Row -->
    <div class="row g-4 mb-5 animate-fadeInUp">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon blue"><i class="bi bi-people"></i></div>
                <div class="stat-value"><?php echo $totalUsers; ?></div>
                <div class="stat-label">Total Users</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon cyan"><i class="bi bi-box-seam"></i></div>
                <div class="stat-value"><?php echo $totalProducts; ?></div>
                <div class="stat-label">Total Products</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon green"><i class="bi bi-cart-check"></i></div>
                <div class="stat-value"><?php echo $totalOrders; ?></div>
                <div class="stat-label">Total Orders</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon yellow"><i class="bi bi-currency-dollar"></i></div>
                <div class="stat-value"><?php echo number_format($totalRevenue, 0); ?></div>
                <div class="stat-label">Total Revenue (EGP)</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Recent Orders -->
        <div class="col-lg-8 animate-fadeInUp" style="animation-delay: 0.1s;">
            <div class="glass-card p-0 overflow-hidden">
                <div class="p-4 border-bottom border-white border-opacity-10 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Recent Orders</h5>
                    <span class="badge bg-primary bg-opacity-10 text-primary">Last 10</span>
                </div>
                <div class="table-responsive">
                    <table class="table mb-0 align-middle">
                        <thead>
                            <tr>
                                <th class="ps-4">Order ID</th>
                                <th>Customer</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th class="pe-4">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentOrders as $ro): ?>
                                <tr>
                                    <td class="ps-4 text-accent fw-bold">#<?php echo $ro['id']; ?></td>
                                    <td><?php echo sanitize($ro['buyer_name']); ?></td>
                                    <td><?php echo number_format($ro['total'], 2); ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo $ro['status']; ?>">
                                            <?php echo ucfirst($ro['status']); ?>
                                        </span>
                                    </td>
                                    <td class="pe-4 text-white-50 small"><?php echo date('M d, H:i', strtotime($ro['created_at'])); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- User Management -->
        <div class="col-lg-4 animate-fadeInUp" style="animation-delay: 0.2s;">
            <div class="glass-card p-0 overflow-hidden">
                <div class="p-4 border-bottom border-white border-opacity-10">
                    <h5 class="mb-0">User Directory</h5>
                </div>
                <div class="p-3" style="max-height: 500px; overflow-y: auto;">
                    <?php foreach ($users as $u): ?>
                        <div class="d-flex align-items-center justify-content-between p-3 rounded mb-2 <?php echo $u['is_active'] ? 'bg-secondary bg-opacity-10' : 'bg-danger bg-opacity-10'; ?> border border-white border-opacity-10">
                            <div class="min-width-0">
                                <div class="fw-bold text-truncate"><?php echo sanitize($u['username']); ?></div>
                                <div class="small text-white-50 text-truncate"><?php echo $u['email']; ?></div>
                                <span class="badge rounded-pill bg-dark text-white-50 mt-1"><?php echo strtoupper($u['role']); ?></span>
                            </div>
                            <div class="ms-3">
                                <a href="admin.php?toggle_user=<?php echo $u['id']; ?>" class="btn btn-sm <?php echo $u['is_active'] ? 'btn-outline-danger' : 'btn-success'; ?>" title="<?php echo $u['is_active'] ? 'Deactivate' : 'Activate'; ?>">
                                    <i class="bi <?php echo $u['is_active'] ? 'bi-person-x' : 'bi-person-check'; ?>"></i>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
