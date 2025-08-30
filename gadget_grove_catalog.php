<?php
// gadget_grove_catalog.php

// Task 1: Basic Product List (Indexed Array)
$productNames = ["Laptop", "Smartphone", "Tablet", "Headphones"];
$productPrices = [999.99, 499.99, 349.99, 79.99];

// Display product names using implode
echo "Product Names: " . implode(", ", $productNames) . "\n";

// Access prices using indexed arrays
echo "First Product Price: $" . $productPrices[0] . "\n";
echo "Last Product Price: $" . $productPrices[count($productPrices) - 1] . "\n";

// Task 2: Detailed Product View (Associative Array)
$productDetails = [
    "name" => $productNames[0],
    "price" => $productPrices[0],
    "brand" => "BrandX",
    "inStock" => true,
    "description" => "A high-performance laptop with 16GB RAM and 512GB SSD.",
    "warranty" => "2 years"
];

// Display detailed product view
echo "\nDetailed Product View:\n";
echo "Name: " . $productDetails['name'] . "\n";
echo "Price: $" . number_format($productDetails['price'], 2) . "\n";
echo "Brand: " . $productDetails['brand'] . "\n";
echo "In Stock: " . ($productDetails['inStock'] ? "Yes" : "No") . "\n";
echo "Description: " . $productDetails['description'] . "\n";
echo "Warranty: " . $productDetails['warranty'] . "\n";

// Task 3: Full Catalog (Multidimensional Array)
$fullCatalog = [
    ["id" => 1, "name" => "Laptop", "price" => 999.99, "inStock" => true],
    ["id" => 2, "name" => "Smartphone", "price" => 499.99, "inStock" => false],
    ["id" => 3, "name" => "Tablet", "price" => 349.99, "inStock" => true],
    ["id" => 4, "name" => "Headphones", "price" => 79.99, "inStock" => true]
];

// Loop through the catalog and print product name and formatted price
echo "\nFull Catalog:\n";
foreach ($fullCatalog as $product) {
    echo "Name: " . $product['name'] . " | Price: $" . number_format($product['price'], 2) . "\n";
}

?>
