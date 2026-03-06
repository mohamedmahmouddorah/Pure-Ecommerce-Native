<?php
require_once 'config.php';
require_once 'functions.php';

requireSeller();

$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$msg = "";
$msg_type = "";

try {
    // Verify ownership
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ? AND seller_id = ?");
    $stmt->execute([$product_id, $_SESSION['user_id']]);
    $p = $stmt->fetch();

    if (!$p && !isAdmin()) {
        redirect('my_products.php');
    }

    $catStmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
    $categories = $catStmt->fetchAll();

} catch (PDOException $e) {
    redirect('my_products.php');
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = sanitize($_POST['name']);
    $desc = sanitize($_POST['description']);
    $price = (float)$_POST['price'];
    $cat_id = (int)$_POST['category_id'];
    $stock = (int)$_POST['stock'];
    $active = isset($_POST['is_active']) ? 1 : 0;
    
    if (empty($name) || $price < 0 || $cat_id <= 0 || $stock < 0) {
        $msg = "Invalid inputs detected.";
        $msg_type = "error";
    } else {
        $imageFilename = $p['image']; // Default to current
        
        // Only upload if a new file is provided
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = uploadProductImage($_FILES['image']);
            if ($uploadResult['success']) {
                deleteProductImage($p['image']); // Remove old
                $imageFilename = $uploadResult['filename'];
            } else {
                $msg = $uploadResult['error'];
                $msg_type = "error";
            }
        }

        if ($msg_type !== "error") {
            try {
                $upStmt = $pdo->prepare("UPDATE products SET category_id = ?, name = ?, description = ?, price = ?, image = ?, stock = ?, is_active = ? WHERE id = ?");
                $upStmt->execute([$cat_id, $name, $desc, $price, $imageFilename, $stock, $active, $product_id]);
                
                redirect('my_products.php?success=edited');
            } catch (PDOException $e) {
                $msg = "Error updating product.";
                $msg_type = "error";
            }
        }
    }
}

include 'header.php';
?>

<div class="py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8 animate-fadeInUp">
            <div class="glass-card">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h3><i class="bi bi-pencil-square me-2 text-primary"></i> Edit Product</h3>
                    <a href="my_products.php" class="btn btn-outline-light btn-sm">Cancel</a>
                </div>

                <?php if($msg): ?>
                    <div class="alert alert-danger animate-fadeIn">
                        <i class="bi bi-exclamation-triangle me-2"></i> <?php echo $msg; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label">Product Name</label>
                            <input type="text" class="form-control" name="name" value="<?php echo sanitize($p['name']); ?>" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Category</label>
                            <select class="form-select" name="category_id" required>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>" <?php echo ($p['category_id'] == $cat['id']) ? 'selected' : ''; ?>>
                                        <?php echo sanitize($cat['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Price (EGP)</label>
                            <input type="number" step="0.01" class="form-control" name="price" value="<?php echo $p['price']; ?>" required>
                        </div>
                        
                        <div class="col-md-3">
                            <label class="form-label">Stock</label>
                            <input type="number" class="form-control" name="stock" value="<?php echo $p['stock']; ?>" required>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description"><?php echo sanitize($p['description']); ?></textarea>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Replace Image (Optional)</label>
                            <div class="d-flex align-items-center gap-4">
                                <img src="<?php echo $p['image'] ? 'uploads/'.$p['image'] : 'https://via.placeholder.com/100'; ?>" 
                                     class="rounded border border-white border-opacity-10" style="width: 100px; height: 100px; object-fit: cover;">
                                <div class="file-upload-wrapper flex-grow-1 py-4" onclick="document.getElementById('productImage').click()">
                                    <i class="bi bi-cloud-upload upload-icon fs-2"></i>
                                    <div class="upload-text">Click to change</div>
                                    <input type="file" name="image" id="productImage" accept="image/*" class="d-none">
                                </div>
                            </div>
                        </div>

                        <div class="col-12 my-3">
                            <div class="form-check form-switch glass-card-static p-3 border-0 bg-secondary bg-opacity-25 d-flex align-items-center gap-2">
                                <label class="form-check-label flex-grow-1" for="is_active">Product Visibility (Active/Publicly visible)</label>
                                <input class="form-check-input ms-0" type="checkbox" name="is_active" id="is_active" <?php echo $p['is_active'] ? 'checked' : ''; ?>>
                            </div>
                        </div>

                        <div class="col-12 mt-2">
                            <button type="submit" class="btn btn-primary btn-lg w-100 py-3">Update Product Details</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
