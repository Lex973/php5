<?php
class Product {
    public static int $total = 0;

    public function __construct() {
        self::$total++;
    }

    public static function getTotal(): int {
        return self::$total;
    }
}

$products = [];
for ($i = 0; $i < 5; $i++) {
    $products[] = new Product();
}

echo '<h2>1. Счётчик объектов</h2>';
echo 'До unset(): ' . Product::getTotal() . '<br>';
unset($products[0]);
echo 'После unset(): ' . Product::getTotal() . '<br>';
echo 'Счётчик хранит количество созданных товаров, а unset() не уменьшает его.';
