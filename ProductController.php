<?php
namespace App\Controllers;

use App\Models\Product;

class ProductController {
    public function showProduct(Product $product) {
        echo "📦 <b>Producto cargado mediante PSR-4:</b><br>";
        echo "Descripción: " . $product->getDescription() . "<br>";
        echo "Precio: $" . $product->getPrice() . "<br>";
        echo "Stock disponible: " . $product->getStock() . " unidades.<br>";
    }
}
