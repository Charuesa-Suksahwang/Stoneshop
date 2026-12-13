<?php 
require_once '../core/config.php'; 
if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM Product WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $row = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($row['productname']); ?> | Universal Scent</title>
    <link href="https://fonts.googleapis.com/css2?family=Mali:wght@400;600;700&display=swap" rel="stylesheet">
    <style>

        body, html {
            cursor: url('https://cur.cursors-4u.net/cursors/cur-11/cur1054.cur'), auto !important;
        }
        
        a, button, input, select, textarea { 
            cursor: url('https://cur.cursors-4u.net/cursors/cur-11/cur1054.cur'), pointer !important; 
        }
        body, html { font-family: 'Mali', cursive; background-color: #f1f5f9; background-image: radial-gradient(#cbd5e1 2px, transparent 2px); background-size: 20px 20px; color: #1e293b;}
        
        .container { background-color: rgba(255, 255, 255, 0.95); max-width: 800px; margin: 30px auto; padding: 40px; border: 3px solid #1e293b; border-radius: 30px; box-shadow: 10px 10px 0px #6366f1; position: relative; }
        
        .back-link { display: inline-block; text-decoration: none; color: #1e293b; font-weight: bold; font-size: 0.85rem; border: 2px solid #1e293b; padding: 6px 15px; border-radius: 12px; margin-bottom: 25px; transition: 0.2s;}
        .back-link:hover { background: #1e293b; color: #2dd4bf; }

        .product-grid { display: grid; grid-template-columns: 1fr 1.2fr; gap: 35px; align-items: start; }
        
        .image-section img { width: 100%; border-radius: 20px; border: 3px solid #1e293b; box-shadow: 6px 6px 0px #2dd4bf; }
        
        .info-section h1 { color: #1e293b; font-size: 2rem; margin: 0 0 10px 0; text-transform: uppercase; font-weight: 900;}
        .category-tag { background: #1e293b; color: #a5b4fc; padding: 4px 12px; border-radius: 8px; font-size: 0.75rem; font-weight: bold; display: inline-block; margin-bottom: 10px; }
        
        .price-tag { font-size: 2.2rem; color: #4f46e5; font-weight: 900; margin: 15px 0; border-bottom: 2px dotted #cbd5e1; padding-bottom: 15px; }
        
        .scent-description { font-size: 1rem; line-height: 1.6; color: #475569; background: #f8fafc; padding: 20px; border-radius: 20px; border-left: 5px solid #6366f1; }
        
        .specs { margin-top: 25px; display: grid; grid-template-columns: 1fr 1fr; gap: 12px; font-size: 0.85rem; color: #64748b; }
        .spec-item b { color: #1e293b; }

        .btn-wishlist { 
            background: #1e293b; color: #2dd4bf; padding: 12px 30px; border-radius: 30px; 
            border: 3px solid #1e293b; font-weight: 900; margin-top: 25px; 
            font-size: 1rem; transition: 0.3s; box-shadow: 4px 4px 0px #6366f1; cursor: pointer; width: 100%; text-transform: uppercase;
        }
        .btn-wishlist:hover { transform: translate(-2px, -2px); box-shadow: 6px 6px 0px #1e293b; background: #2dd4bf; color: #1e293b; }
        
        @media (max-width: 600px) {
            .product-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
<div class="container">
    <a href="list.php" class="back-link">← BACK TO SHOP</a>
    <div class="product-grid">
        <div class="image-section">
            <img src="<?php echo $row['img'] ? $row['img'] : 'https://via.placeholder.com/500/1e293b/2dd4bf?text=NO+PIC'; ?>">
        </div>
        <div class="info-section">
            <div class="category-tag">UNISEX COLLECTION</div>
            <h1><?php echo htmlspecialchars($row['productname']); ?></h1>
            <div class="price-tag">฿<?php echo number_format($row['price'], 2); ?></div>
            
            <div class="scent-description">
                <?php echo nl2br(htmlspecialchars($row['detail'])); ?>
            </div>
            
            <div class="specs">
                <div class="spec-item"><b>VOLUME:</b> <?php echo htmlspecialchars($row['volume']); ?></div>
                <div class="spec-item"><b>FDA NO:</b> <?php echo htmlspecialchars($row['fda_num']); ?></div>
                <div class="spec-item"><b>IN STOCK:</b> <?php echo number_format($row['stock']); ?> units</div>
            </div>
            
            <button class="btn-wishlist" onclick="alert('Added to your collection! ')">ADD TO WISHLIST</button>
        </div>
    </div>
</div>
</body>
</html>