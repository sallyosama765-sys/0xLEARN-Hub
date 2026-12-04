<?php
session_start();
if (!isset($_SESSION['user_id'])) { header("Location: index.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Learning Tracks - 0xLEARN</title>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { background: #0a0e14; color: #c7d1db; font-family: 'JetBrains Mono', monospace; padding: 40px; }
        .container { max-width: 1000px; margin: 0 auto; background: #10161f; padding: 30px; border-radius: 8px; border: 1px solid #2a3644; }
        h1 { color: #ff8c42; }
        .step { background: #0a0e14; padding: 15px; margin: 10px 0; border-left: 3px solid #3ddc97; }
        .back { color: #5aa9ff; text-decoration: none; display: inline-block; margin-bottom: 20px;}
    </style>
</head>
<body>
    <div class="container">
        <a href="dashboard.php" class="back">← Back to Main Site</a>
        <h1>Learning Tracks</h1>
        <h2>AI & Security Track</h2>
        <div class="step">STEP 01: Python for data & automation</div>
        <div class="step">STEP 02: Data analysis basics</div>
        <div class="step">STEP 03: Machine learning fundamentals</div>
        <div class="step">STEP 04: Deep learning & transformers</div>
    </div>
</body>
</html>