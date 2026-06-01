<?php
// Requerir el autoloader que generará Composer
require_once __DIR__ . '/../vendor/autoload.php';

use App\Controllers\ProductController;
use App\Models\Product;

$productoModel = new Product("Laptop HP", 450.00, 15);
$controller = new ProductController();

$controller->showProduct($productoModel);
