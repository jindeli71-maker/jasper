<?php
// Create placeholder images for all products

$productsDir = 'assets/images/products/';

// Create the directory if it doesn't exist
if (!is_dir($productsDir)) {
    mkdir($productsDir, 0755, true);
    echo "Created products directory\n";
}

// Create placeholder images for all products (product1.jpg to product30.jpg)
for ($i = 1; $i <= 30; $i++) {
    $filename = "product{$i}.jpg";
    $filepath = $productsDir . $filename;
    
    // Create a simple placeholder image with GD
    $width = 800;
    $height = 800;
    
    // Create image
    $image = imagecreate($width, $height);
    
    // Allocate colors
    $background = imagecolorallocate($image, 240, 240, 240); // Light gray
    $border = imagecolorallocate($image, 200, 200, 200); // Gray
    $textColor = imagecolorallocate($image, 100, 100, 100); // Dark gray
    
    // Fill background
    imagefilledrectangle($image, 0, 0, $width, $height, $background);
    
    // Draw border
    imagerectangle($image, 0, 0, $width-1, $height-1, $border);
    
    // Add text
    $text = "Product {$i}";
    $font = 5; // Built-in font
    $textWidth = imagefontwidth($font) * strlen($text);
    $textHeight = imagefontheight($font);
    $x = ($width - $textWidth) / 2;
    $y = ($height - $textHeight) / 2;
    
    imagestring($image, $font, $x, $y, $text, $textColor);
    
    // Add secondary text
    $secondaryText = "Sample Image";
    $secondaryTextWidth = imagefontwidth($font) * strlen($secondaryText);
    $x2 = ($width - $secondaryTextWidth) / 2;
    $y2 = ($height - $textHeight) / 2 + 30;
    
    imagestring($image, $font, $x2, $y2, $secondaryText, $textColor);
    
    // Save image
    imagejpeg($image, $filepath, 85);
    
    // Free memory
    imagedestroy($image);
    
    echo "Created placeholder image: $filename\n";
}

echo "\nSuccessfully created 30 placeholder images!\n";
echo "All products now have corresponding image files.\n";
?>