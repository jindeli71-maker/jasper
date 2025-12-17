<?php
require_once 'config/db.php';

try {
    $conn = getDBConnection();
    echo "Database connection successful\n";
    
    // Array of new products to add
    $newProducts = [
        // Electronics
        ['category_id' => 1, 'name' => '平板电脑', 'description' => '轻薄便携平板电脑，10英寸屏幕，支持触控笔', 'price' => 1999.00, 'stock' => 40, 'image' => 'product16.jpg'],
        ['category_id' => 1, 'name' => '蓝牙音箱', 'description' => '便携式蓝牙音箱，360度环绕音效，防水设计', 'price' => 299.00, 'stock' => 80, 'image' => 'product17.jpg'],
        ['category_id' => 1, 'name' => '游戏手柄', 'description' => '无线游戏手柄，人体工学设计，支持多平台', 'price' => 199.00, 'stock' => 60, 'image' => 'product18.jpg'],
        
        // Clothing
        ['category_id' => 2, 'name' => '羽绒服', 'description' => '冬季保暖羽绒服，轻薄保暖，多种颜色可选', 'price' => 399.00, 'stock' => 50, 'image' => 'product19.jpg'],
        ['category_id' => 2, 'name' => '连衣裙', 'description' => '优雅女士连衣裙，适合多种场合穿着', 'price' => 159.00, 'stock' => 70, 'image' => 'product20.jpg'],
        ['category_id' => 2, 'name' => '运动套装', 'description' => '男女通用运动套装，透气舒适，适合健身', 'price' => 259.00, 'stock' => 90, 'image' => 'product21.jpg'],
        
        // Home & Kitchen
        ['category_id' => 3, 'name' => '咖啡机', 'description' => '全自动咖啡机，一键制作多种咖啡', 'price' => 899.00, 'stock' => 25, 'image' => 'product22.jpg'],
        ['category_id' => 3, 'name' => '空气净化器', 'description' => '高效空气净化器，去除PM2.5和异味', 'price' => 1299.00, 'stock' => 30, 'image' => 'product23.jpg'],
        ['category_id' => 3, 'name' => '电饭煲', 'description' => '智能电饭煲，多种烹饪模式，24小时预约', 'price' => 299.00, 'stock' => 45, 'image' => 'product24.jpg'],
        
        // Books
        ['category_id' => 4, 'name' => '摄影教程', 'description' => '专业摄影技巧教程，从入门到精通', 'price' => 79.00, 'stock' => 120, 'image' => 'product25.jpg'],
        ['category_id' => 4, 'name' => '儿童绘本', 'description' => '精美儿童绘本，培养孩子阅读兴趣', 'price' => 49.00, 'stock' => 200, 'image' => 'product26.jpg'],
        ['category_id' => 4, 'name' => '历史书籍', 'description' => '中国历史经典著作，精装收藏版', 'price' => 69.00, 'stock' => 80, 'image' => 'product27.jpg'],
        
        // Sports
        ['category_id' => 5, 'name' => '篮球', 'description' => '专业比赛用篮球，耐磨防滑，手感舒适', 'price' => 89.00, 'stock' => 100, 'image' => 'product28.jpg'],
        ['category_id' => 5, 'name' => '登山包', 'description' => '户外登山背包，大容量设计，舒适背负', 'price' => 199.00, 'stock' => 60, 'image' => 'product29.jpg'],
        ['category_id' => 5, 'name' => '游泳镜', 'description' => '专业游泳镜，防雾设计，舒适贴合', 'price' => 59.00, 'stock' => 150, 'image' => 'product30.jpg']
    ];
    
    // Prepare statement for inserting products
    $stmt = $conn->prepare("INSERT INTO products (category_id, name, description, price, stock, image) VALUES (?, ?, ?, ?, ?, ?)");
    
    $addedCount = 0;
    foreach ($newProducts as $product) {
        $stmt->bind_param(
            "issdis", 
            $product['category_id'],
            $product['name'],
            $product['description'],
            $product['price'],
            $product['stock'],
            $product['image']
        );
        
        if ($stmt->execute()) {
            echo "Added product: " . $product['name'] . "\n";
            $addedCount++;
        } else {
            echo "Failed to add product: " . $product['name'] . " - " . $stmt->error . "\n";
        }
    }
    
    $stmt->close();
    closeDBConnection($conn);
    
    echo "\nSuccessfully added $addedCount new products!\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}