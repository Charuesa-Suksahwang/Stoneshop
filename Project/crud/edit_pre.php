<?php 
require_once '../core/config.php'; 
if (!isset($_GET['id'])) { header("Location: ../views/list.php"); exit(); }
$stmt = $pdo->prepare("SELECT * FROM Product WHERE id = ?");
$stmt->execute([$_GET['id']]);
$product = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title> Edit Scent </title>
    <link href="https://fonts.googleapis.com/css2?family=Mali:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
      
        body, html {
             cursor: url('https://cur.cursors-4u.net/cursors/cur-11/cur1054.cur'), auto !important;
            margin: 0; padding: 20px;
        }
        
        a, button, input, select, textarea { 
            cursor: url('https://cur.cursors-4u.net/cursors/cur-11/cur1054.cur'), pointer !important; 
        }
        body, html { font-family: 'Mali', cursive; background-color: #f1f5f9; background-image: radial-gradient(#cbd5e1 2px, transparent 2px); background-size: 20px 20px; color: #1e293b; cursor:}
        a, button, input, textarea { cursor: url('https://cur.cursors-4u.net/cursors/cur-9/cur862.cur'), pointer !important; }
        .container { background-color: rgba(255, 255, 255, 0.95); max-width: 550px; margin: 20px auto; padding: 35px; border: 3px solid #1e293b; border-radius: 25px; box-shadow: 8px 8px 0px #6366f1; }
        h2 { color: #1e293b; text-align: center; font-size: 1.6rem; margin-bottom: 25px; text-transform: uppercase; font-weight: 900; letter-spacing: 1px;}
        .btn-back { display: inline-block; color: #64748b; text-decoration: none; font-weight: bold; border: 2px solid #cbd5e1; padding: 5px 15px; border-radius: 10px; margin-bottom: 20px; transition: 0.2s; font-size: 0.85rem;}
        .btn-back:hover { background: #1e293b; color: #2dd4bf; border-color: #1e293b; }
        label { display: block; margin-top: 15px; font-weight: 800; color: #4f46e5; font-size: 0.95rem; text-transform: uppercase;}
        input, textarea { width: 100%; padding: 12px; margin: 5px 0; border: 2px solid #cbd5e1; border-radius: 15px; box-sizing: border-box; font-family: 'Mali'; outline: none; transition: 0.3s; background-color: #f8fafc; }
        input:focus, textarea:focus { border-color: #6366f1; background-color: #fff; box-shadow: 4px 4px 0px #e0e7ff; }
        
        .preview-img { width: 100px; height: 100px; object-fit: cover; border-radius: 15px; border: 3px solid #1e293b; margin: 10px 0; box-shadow: 4px 4px 0px #2dd4bf; }
        
        .btn-update { background-color: #2dd4bf; color: #1e293b; padding: 15px; border: 3px solid #1e293b; width: 100%; border-radius: 30px; font-weight: 900; font-size: 1.1rem; margin-top: 25px; box-shadow: 5px 5px 0px #1e293b; transition: 0.3s; letter-spacing: 1px; }
        .btn-update:hover { transform: translate(-2px, -2px); box-shadow: 7px 7px 0px #6366f1; background: #6366f1; color: #fff; border-color: #1e293b;}
        .row { display: flex; gap: 15px; } .col { flex: 1; }
    </style>
</head>
<body>
<div class="container">
    <a href="../views/list.php" class="btn-back">← CANCEL EDIT</a>
    <h2> Update Scent</h2>
    
    <form method="POST" action="edit_save.php" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
        <input type="hidden" name="existing_img" value="<?php echo $product['img']; ?>">

        <label>Scent Name</label>
        <input type="text" name="productname" value="<?php echo htmlspecialchars($product['productname']); ?>" required>
        
        <div class="row">
            <div class="col"><label>Reg No.</label><input type="text" name="fda_num" value="<?php echo htmlspecialchars($product['fda_num']); ?>"></div>
            <div class="col"><label>Volume</label><input type="text" name="volume" value="<?php echo htmlspecialchars($product['volume']); ?>" required></div>
        </div>

        <div class="row">
            <div class="col"><label>Price (฿)</label><input type="number" step="0.01" name="price" value="<?php echo $product['price']; ?>" required></div>
            <div class="col"><label>In Stock</label><input type="number" name="stock" value="<?php echo $product['stock']; ?>" required></div>
        </div>

        <label>Details</label>
        <textarea name="detail" rows="3"><?php echo htmlspecialchars($product['detail']); ?></textarea>

        <label>Current Photo</label>
        <img src="<?php echo $product['img'] ? $product['img'] : 'https://via.placeholder.com/150'; ?>" class="preview-img"><br>

        <label>Update Image (URL or Upload)</label>
        <input type="text" name="img_url" placeholder="Paste new URL...">
        <input type="file" name="img_upload" accept="image/*" style="border:none; padding:0; background:transparent;">
        
        <button type="submit" class="btn-update">UPDATE RECORD</button>
    </form>
</div>
</body>
</html>