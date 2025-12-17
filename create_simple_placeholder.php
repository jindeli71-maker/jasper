<?php
// Create a simple text file that can act as a placeholder image

$productsDir = 'assets/images/products/';

// Create the directory if it doesn't exist
if (!is_dir($productsDir)) {
    mkdir($productsDir, 0755, true);
    echo "Created products directory\n";
}

// Create a simple SVG placeholder that can be used as an image
$svgContent = '<?xml version="1.0" encoding="UTF-8"?>
<svg width="800" height="800" xmlns="http://www.w3.org/2000/svg">
  <rect width="100%" height="100%" fill="#f0f0f0"/>
  <rect x="1" y="1" width="798" height="798" fill="none" stroke="#ccc" stroke-width="2"/>
  <text x="50%" y="50%" font-family="Arial, sans-serif" font-size="36" fill="#666" text-anchor="middle" dominant-baseline="middle">Product Image</text>
  <text x="50%" y="55%" font-family="Arial, sans-serif" font-size="24" fill="#999" text-anchor="middle" dominant-baseline="middle">Placeholder</text>
</svg>';

// Save as a JPG file (even though it's SVG content)
$placeholderPath = $productsDir . 'placeholder_template.jpg';
file_put_contents($placeholderPath, $svgContent);
echo "Created placeholder template: placeholder_template.jpg\n";

// Now copy this template for all products
for ($i = 1; $i <= 30; $i++) {
    $filename = "product{$i}.jpg";
    $filepath = $productsDir . $filename;
    
    // Copy the template
    copy($placeholderPath, $filepath);
    echo "Created placeholder image: $filename\n";
}

// Remove the template file
unlink($placeholderPath);

echo "\nSuccessfully created 30 placeholder images!\n";
echo "All products now have corresponding image files.\n";
?>