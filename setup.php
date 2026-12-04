<?php
try {
    $db = new PDO('sqlite:cyberhub.db');
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // 1. جدول المستخدمين
    $db->exec("CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT, 
        username TEXT NOT NULL UNIQUE, 
        password TEXT NOT NULL
    )");
    
    // 2. جدول السوق (لرفع الملفات وبيعها)
    $db->exec("CREATE TABLE IF NOT EXISTS marketplace (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        seller_name TEXT NOT NULL,
        file_name TEXT NOT NULL,
        file_path TEXT NOT NULL,
        price REAL NOT NULL
    )");

    // إدخال حساب تجريبي
    $stmt = $db->prepare("INSERT OR IGNORE INTO users (username, password) VALUES ('student', '12345')");
    $stmt->execute();
    
    echo "<h1 style='color:green; font-family:sans-serif; text-align:center; margin-top:50px;'>Database & Tables Ready! <br><br><a href='index.php'>Go to Login</a></h1>";
} catch (PDOException $e) { 
    echo "Error: " . $e->getMessage(); 
}
?>