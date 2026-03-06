<?php
/**
 * Core Functions - Helpers, Upload Security, Auth Checks
 */

// ============ AUTH HELPERS ============

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isSeller() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'seller';
}

function isBuyer() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'buyer';
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: login.php?error=please_login");
        exit();
    }
}

function requireSeller() {
    requireLogin();
    // Allow any logged-in user to sell as per requirement
}

function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header("Location: index.php?error=unauthorized");
        exit();
    }
}

function sanitize($str) {
    return htmlspecialchars(trim($str), ENT_QUOTES, 'UTF-8');
}

function redirect($url) {
    header("Location: $url");
    exit();
}

// ============ SECURE FILE UPLOAD ============

/**
 * Securely upload a product image.
 * Validates by:
 *   1. File size (max 5MB)
 *   2. Extension whitelist
 *   3. MIME type from file CONTENT (finfo - reads actual bytes)
 *   4. getimagesize() to confirm it's a real image (reads image header bytes)
 *   5. Magic bytes verification (reads first bytes of the file)
 *
 * @param array $file - $_FILES['image']
 * @return array ['success' => bool, 'filename' => string|null, 'error' => string|null]
 */
function uploadProductImage($file) {
    $result = ['success' => false, 'filename' => null, 'error' => null];

    // Check if file was uploaded
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        $result['error'] = 'No file uploaded or upload error occurred.';
        return $result;
    }

    $tmpPath = $file['tmp_name'];
    $originalName = $file['name'];
    $fileSize = $file['size'];

    // 1. Check file size (max 5MB)
    $maxSize = 5 * 1024 * 1024; // 5MB
    if ($fileSize > $maxSize) {
        $result['error'] = 'File size exceeds 5MB limit.';
        return $result;
    }

    // 2. Check extension whitelist
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    if (!in_array($extension, $allowedExtensions)) {
        $result['error'] = 'Invalid file extension. Allowed: ' . implode(', ', $allowedExtensions);
        return $result;
    }

    // 3. Check MIME type from file CONTENT using finfo (reads actual file bytes)
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->file($tmpPath);
    $allowedMimes = [
        'image/jpeg',
        'image/png',
        'image/gif',
        'image/webp'
    ];
    if (!in_array($mimeType, $allowedMimes)) {
        $result['error'] = 'هذا الملف غير مسموح به! لقد تم اكتشاف محاولة تغيير امتداد الملف الأساسي.';
        return $result;
    }

    // 4. Verify with getimagesize() - reads image header bytes
    $imageInfo = @getimagesize($tmpPath);
    if ($imageInfo === false) {
        $result['error'] = 'File is not a valid image (getimagesize check failed). This file may be disguised as an image.';
        return $result;
    }

    // 5. Verify magic bytes (first bytes of the file)
    $handle = fopen($tmpPath, 'rb');
    $bytes = fread($handle, 12);
    fclose($handle);

    $validMagic = false;
    // JPEG: FF D8 FF
    if (substr($bytes, 0, 3) === "\xFF\xD8\xFF") {
        $validMagic = true;
    }
    // PNG: 89 50 4E 47
    elseif (substr($bytes, 0, 4) === "\x89\x50\x4E\x47") {
        $validMagic = true;
    }
    // GIF: GIF87a or GIF89a
    elseif (substr($bytes, 0, 3) === "GIF") {
        $validMagic = true;
    }
    // WEBP: RIFF....WEBP
    elseif (substr($bytes, 0, 4) === "RIFF" && substr($bytes, 8, 4) === "WEBP") {
        $validMagic = true;
    }

    if (!$validMagic) {
        $result['error'] = 'هذا الملف غير مسموح به! لقد تم اكتشاف محاولة تغيير امتداد الملف الأساسي.';
        return $result;
    }

    // All checks passed - generate unique filename and move
    $newFilename = uniqid('prod_', true) . '.' . $extension;
    $uploadDir = __DIR__ . '/uploads/';

    // Create uploads directory if it doesn't exist
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $destination = $uploadDir . $newFilename;
    if (move_uploaded_file($tmpPath, $destination)) {
        $result['success'] = true;
        $result['filename'] = $newFilename;
    } else {
        $result['error'] = 'Failed to move uploaded file.';
    }

    return $result;
}

/**
 * Delete a product image from uploads folder
 */
function deleteProductImage($filename) {
    if ($filename) {
        $path = __DIR__ . '/uploads/' . $filename;
        if (file_exists($path)) {
            unlink($path);
        }
    }
}

// ============ CART HELPERS ============

/**
 * Get cart from session (primary) or cookie (fallback)
 */
function getCart() {
    if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
        return $_SESSION['cart'];
    }
    if (isset($_COOKIE['cart'])) {
        $cart = json_decode($_COOKIE['cart'], true);
        if (is_array($cart)) {
            $_SESSION['cart'] = $cart; // Sync to session
            return $cart;
        }
    }
    return [];
}

/**
 * Save cart to both session and cookie
 */
function saveCart($cart) {
    $_SESSION['cart'] = $cart;
    $json = json_encode($cart);
    setcookie('cart', $json, time() + (86400 * 30), '/'); // 30 days
}

/**
 * Add item to cart
 */
function addToCart($productId, $qty = 1) {
    $cart = getCart();
    $productId = (int)$productId;
    $qty = max(1, (int)$qty);

    if (isset($cart[$productId])) {
        $cart[$productId] += $qty;
    } else {
        $cart[$productId] = $qty;
    }
    saveCart($cart);
    return $cart;
}

/**
 * Remove item from cart
 */
function removeFromCart($productId) {
    $cart = getCart();
    $productId = (int)$productId;
    unset($cart[$productId]);
    saveCart($cart);
    return $cart;
}

/**
 * Update item quantity in cart
 */
function updateCartQty($productId, $qty) {
    $cart = getCart();
    $productId = (int)$productId;
    $qty = (int)$qty;

    if ($qty <= 0) {
        unset($cart[$productId]);
    } else {
        $cart[$productId] = $qty;
    }
    saveCart($cart);
    return $cart;
}

/**
 * Get cart item count
 */
function getCartCount() {
    $cart = getCart();
    return array_sum($cart);
}

/**
 * Clear cart completely
 */
function clearCart() {
    $_SESSION['cart'] = [];
    setcookie('cart', '', time() - 3600, '/');
}

/**
 * Get cart items with product details from DB
 */
function getCartWithDetails($pdo) {
    $cart = getCart();
    if (empty($cart)) return ['items' => [], 'total' => 0];

    $ids = array_keys($cart);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));

    $stmt = $pdo->prepare("SELECT p.*, u.username as seller_name FROM products p JOIN users u ON p.seller_id = u.id WHERE p.id IN ($placeholders) AND p.is_active = 1");
    $stmt->execute($ids);
    $products = $stmt->fetchAll();

    $items = [];
    $total = 0;
    foreach ($products as $product) {
        $qty = $cart[$product['id']];
        $subtotal = $product['price'] * $qty;
        $total += $subtotal;
        $items[] = [
            'product' => $product,
            'quantity' => $qty,
            'subtotal' => $subtotal
        ];
    }

    return ['items' => $items, 'total' => $total];
}
?>
