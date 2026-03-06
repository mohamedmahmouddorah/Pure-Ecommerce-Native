<?php
require_once 'config.php';
session_destroy();
setcookie('cart', '', time() - 3600, '/');
header("Location: login.php");
exit();
?>
