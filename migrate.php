<?php
/**
 * Migration Script - Run this once to create the database and tables
 * Visit: http://localhost/PureSoft/E-commerce/migrate.php
 */

$host = 'localhost';
$username = 'root';
$password = '';
$charset = 'utf8mb4';

try {
    // Connect without database first
    $pdo = new PDO("mysql:host=$host;charset=$charset", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);

    // Read and execute schema
    $sql = file_get_contents(__DIR__ . '/schema.sql');
    $pdo->exec($sql);

    echo "<!DOCTYPE html><html><head><meta charset='UTF-8'><title>Migration</title>";
    echo "<link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css'>";
    echo "<style>body{background:#0f172a;color:#f8fafc;display:flex;align-items:center;justify-content:center;min-height:100vh;font-family:'Inter',sans-serif;}</style>";
    echo "</head><body>";
    echo "<div class='text-center'>";
    echo "<h1 class='mb-4'>✅ Database Created Successfully!</h1>";
    echo "<p class='text-muted mb-4'>Database <strong>puresoft_ecommerce</strong> has been created with all tables and seed data.</p>";
    echo "<p class='text-muted'>Admin Login: <strong>admin@puresoft.com</strong> / <strong>password</strong></p>";
    echo "<a href='login.php' class='btn btn-primary btn-lg mt-3'>Go to Login</a>";
    echo "</div></body></html>";

} catch (PDOException $e) {
    echo "<!DOCTYPE html><html><head><meta charset='UTF-8'><title>Migration Error</title>";
    echo "<link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css'>";
    echo "<style>body{background:#0f172a;color:#f8fafc;display:flex;align-items:center;justify-content:center;min-height:100vh;}</style>";
    echo "</head><body>";
    echo "<div class='text-center'>";
    echo "<h1 class='mb-4'>❌ Migration Failed</h1>";
    echo "<p class='text-danger'>" . htmlspecialchars($e->getMessage()) . "</p>";
    echo "</div></body></html>";
}
?>
