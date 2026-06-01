<?php
namespace App\Models;

class Product {
    private $description;
    private $price;
    private $stock;

    public function __construct($description, $price, $stock) {
        $this->description = $description;
        $this->price = $price;
        $this->stock = $stock;
    }

    public function getDescription() { return $this->description; }
    public function getPrice() { return $this->price; }
    public function getStock() { return $this->stock; }
}
