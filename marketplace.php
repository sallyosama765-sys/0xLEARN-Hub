<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }

$message = "";

// رفع ملف جديد
if (isset($_POST['upload'])) {
    $price = $_POST['price'];
    $file_name = $_FILES['file']['name'];
    $target = "uploads/" . basename($file_name);
    
    if (move_uploaded_file($_FILES['file']['tmp_name'], $target)) {
        $stmt = $db->prepare("INSERT INTO marketplace (seller_name, file_name, file_path, price) VALUES (?, ?, ?, ?)");
        $stmt->execute([$_SESSION['username'], $file_name, $target, $price]);
        $message = "File uploaded and listed for sale!";
    } else {
        $message = "Failed to upload file.";
    }
}

// جلب الملفات المعروضة
$stmt = $db->query("SELECT * FROM marketplace ORDER BY id DESC");
$files = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Marketplace - 0xLEARN</title>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { background: #0a0e14; color: #c7d1db; font-family: 'JetBrains Mono', monospace; padding: 40px; }
        .container { max-width: 1000px; margin: 0 auto; background: #10161f; padding: 30px; border-radius: 8px; border: 1px solid #2a3644; }
        h1, h2 { color: #ff8c42; }
        .nav a { color: #3ddc97; text-decoration: none; margin-right: 15px;}
        .upload-box { background: #0a0e14; padding: 20px; border: 1px dashed #3ddc97; border-radius: 8px; margin-bottom: 30px;}
        input, button { padding: 10px; margin: 5px 0; background: #10161f; border: 1px solid #2a3644; color: white; border-radius: 4px; width: 100%; box-sizing: border-box;}
        button { background: #ff8c42; color: #0a0e14; font-weight: bold; cursor: pointer; border: none;}
        .file-card { background: #0a0e14; padding: 15px; margin: 10px 0; border-left: 3px solid #3ddc97; display: flex; justify-content: space-between; align-items: center;}
        .price { color: #5aa9ff; font-weight: bold;}
        .success { color: #3ddc97; margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="nav">
            <a href="dashboard.php">← Back to Hub</a>
            <a href="tracks.php">Tracks</a>
            <a href="marketplace.php">Marketplace</a>
        </div>
        <h1>Marketplace</h1>
        <p>Upload your important files and set a price to sell them.</p>

        <?php if($message) echo "<div class='success'>$message</div>"; ?>

        <div class="upload-box">
            <h3>Upload a File</h3>
            <form method="POST" enctype="multipart/form-data">
                <input type="file" name="file" required>
                <input type="number" name="price" placeholder="Price ($)" step="0.01" required>
                <button type="submit" name="upload">Upload & List for Sale</button>
            </form>
        </div>

        <h2>Available Files</h2>
        <?php if(empty($files)) echo "<p>No files for sale yet.</p>"; ?>
        <?php foreach($files as $f): ?>
            <div class="file-card">
                <div>
                    <strong><?php echo $f['file_name']; ?></strong><br>
                    <small>Seller: <?php echo $f['seller_name']; ?></small>
                </div>
                <div>
                    <span class="price">$<?php echo $f['price']; ?></span>
                    <a href="<?php echo $f['file_path']; ?>" download style="color:#3ddc97; margin-left:10px;">Download</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>