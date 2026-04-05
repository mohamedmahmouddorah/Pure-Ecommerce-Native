<?php
require_once 'config.php';
require_once 'functions.php';

requireSeller(); // Protect page

$msg = "";
$msg_type = "";

// Fetch categories for the form
try {
    $catStmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
    $categories = $catStmt->fetchAll();
} catch (PDOException $e) {
    $msg = "Error loading categories.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = sanitize($_POST['name']);
    $desc = sanitize($_POST['description']);
    $price = (float)$_POST['price'];
    $cat_id = (int)$_POST['category_id'];
    $stock = (int)$_POST['stock'];
    
    // Server-side validation
    if (empty($name) || $price < 0 || $cat_id <= 0 || $stock < 0) {
        $msg = "Please fill all required fields correctly.";
        $msg_type = "error";
    } else {
        // Secure File Upload check
        $uploadResult = uploadProductImage($_FILES['image']);
        
        if (!$uploadResult['success']) {
            $msg = "Image Upload Failed: " . $uploadResult['error'];
            $msg_type = "error";
        } else {
            $imageFilename = $uploadResult['filename'];
            
            try {
                $stmt = $pdo->prepare("INSERT INTO products (seller_id, category_id, name, description, price, image, stock, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, 1)");
                if ($stmt->execute([$_SESSION['user_id'], $cat_id, $name, $desc, $price, $imageFilename, $stock])) {
                    $msg = "Product added successfully!";
                    $msg_type = "success";
                    // Clear form values
                    $name = $desc = $price = $stock = "";
                } else {
                    $msg = "Error adding product to database.";
                    $msg_type = "error";
                    deleteProductImage($imageFilename); // Cleanup if DB fails
                }
            } catch (PDOException $e) {
                $msg = "Database error: " . $e->getMessage();
                $msg_type = "error";
                deleteProductImage($imageFilename); // Cleanup
            }
        }
    }
}

include 'header.php';
?>

<div class="py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="glass-card animate-fadeInUp">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h3><i class="bi bi-plus-circle me-2 text-primary"></i> Add New Product</h3>
                    <a href="my_products.php" class="btn btn-outline-light btn-sm"><i class="bi bi-arrow-left me-1"></i> Back to My Shop</a>
                </div>

                <?php if($msg): ?>
                    <div class="alert alert-<?php echo ($msg_type == 'error' ? 'danger' : 'success'); ?> animate-fadeIn">
                        <i class="bi bi-<?php echo ($msg_type == 'error' ? 'exclamation-triangle' : 'check-circle'); ?> me-2"></i> <?php echo $msg; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" enctype="multipart/form-data">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label">Product Name</label>
                            <input type="text" class="form-control" name="name" placeholder="e.g. Wireless Gaming Mouse" value="<?php echo isset($name) ? $name : ''; ?>" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">Category</label>
                            <select class="form-select" name="category_id" required>
                                <option value="">Select Category</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>" <?php echo (isset($cat_id) && $cat_id == $cat['id']) ? 'selected' : ''; ?>>
                                        <?php echo sanitize($cat['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Price (EGP)</label>
                            <input type="number" step="0.01" class="form-control" name="price" placeholder="0.00" value="<?php echo isset($price) ? $price : ''; ?>" required>
                        </div>
                        
                        <div class="col-md-3">
                            <label class="form-label">Stock Qty</label>
                            <input type="number" class="form-control" name="stock" placeholder="10" value="<?php echo isset($stock) ? $stock : ''; ?>" required>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" placeholder="Describe your product details, features, etc."><?php echo isset($desc) ? $desc : ''; ?></textarea>
                        </div>

                        <div class="col-md-12">
                            <label class="form-label">Product Image</label>
                            <div class="file-upload-wrapper" onclick="document.getElementById('productImage').click()">
                                <i class="bi bi-image upload-icon"></i>
                                <div class="upload-text">
                                    <p class="mb-1">Click to <span>upload product image</span> or drag and drop</p>
                                    <p class="text-white-50 fs-xs mb-0">PNG, JPG or WebP (Max 5MB)</p>
                                </div>
                                <input type="file" name="image" id="productImage" accept="image/*" required 
                                    onchange="previewImage(this)"
                                    onclick="event.stopPropagation()">  <!-- ✅ أضف هذا السطر -->
                            </div>
                            <div id="imagePreview" class="text-center d-none">
                                <img src="" alt="Preview" class="mt-3">
                            </div>
                        </div>

                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-primary btn-lg w-100 py-3">
                                <i class="bi bi-cloud-arrow-up me-2"></i> List Product for Sale
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function previewImage(input) {
    const previewContainer = document.getElementById('imagePreview');
    const previewImg = previewContainer.querySelector('img');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            previewContainer.classList.remove('d-none');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

<?php include 'footer.php'; ?>
