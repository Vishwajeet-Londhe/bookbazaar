<?php

try {
    // Connect using PDO
    $conn = new PDO("mysql:host=127.0.0.1;dbname=shop_db", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Load Composer dependencies
require __DIR__ . '/vendor/autoload.php';

// Load environment variables
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

// Stripe keys
$publishableKey = $_ENV['STRIPE_PUBLISHABLE_KEY'] ?? '';
$secretKey = $_ENV['STRIPE_SECRET_KEY'] ?? '';

// Set Stripe API key
\Stripe\Stripe::setApiKey($secretKey);

?>