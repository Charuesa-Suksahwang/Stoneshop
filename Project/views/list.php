<?php require_once '../core/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sakura Magic Inventory </title>
    <link href="https://fonts.googleapis.com/css2?family=Mali:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        
        body, html {
            font-family: 'Mali', cursive;
            background-color: #f1f5f9;
            background-image: radial-gradient(#cbd5e1 2px, transparent 2px);
            background-size: 25px 25px;
            color: #1e293b;
    
            cursor: url('https://cur.cursors-4u.net/cursors/cur-11/cur1054.cur'), auto !important;
            margin: 0; padding: 20px;
        }
        
        a, button, input, select, textarea { 
            cursor: url('https://cur.cursors-4u.net/cursors/cur-11/cur1054.cur'), pointer !important; 
        }

        .container { 
            background-color: rgba(255, 255, 255, 0.95); 
            max-width: 1000px; 
            margin: 20px auto; 
            padding: 40px; 
            border: 5px solid #1e293b; 
            border-radius: 40px; 
            box-shadow: 12px 12px 0px #6366f1; 
        }

        .header-row { display: flex; justify-content: space-between; align-items: center; border-bottom: 4px solid #1e293b; padding-bottom: 20px; margin-bottom: 30px; }
        h2 { margin: 0; color: #1e293b; font-size: 2.2rem; text-transform: uppercase; letter-spacing: 2px; font-weight: 900;}
 
        .btn-add { 
            background-color: #1e293b; color: #2dd4bf; text-decoration: none; 
            font-weight: bold; font-size: 1.1rem; padding: 12px 25px; 
            border-radius: 50px; transition: 0.3s; border: 3px solid #1e293b;
            box-shadow: 5px 5px 0px #2dd4bf; 
        }
        .btn-add:hover { background-color: #2dd4bf; color: #1e293b; transform: translate(-3px, -3px); box-shadow: 8px 8px 0px #1e293b; }

        table { width: 100%; border-collapse: separate; border-spacing: 0; background: white; border: 4px solid #1e293b; border-radius: 20px; overflow: hidden; }
        th { background-color: #1e293b; color: #2dd4bf; padding: 18px; font-weight: 700; text-align: left; font-size: 1.1rem; text-transform: uppercase; letter-spacing: 1px;}
        td { padding: 15px; border-bottom: 2px solid #e2e8f0; vertical-align: middle; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background-color: #f8fafc; } 

        .product-img { width: 85px; height: 85px; object-fit: cover; border-radius: 15px; border: 3px solid #1e293b; box-shadow: 4px 4px 0px #6366f1; transition: 0.3s; display: block;}
        .product-img:hover { transform: scale(1.1) rotate(-5deg); box-shadow: 6px 6px 0px #1e293b;}
        
        .badge { display: inline-block; background: #1e293b; color: #a5b4fc; font-size: 0.75em; padding: 5px 12px; border-radius: 20px; margin-top: 8px; font-weight: bold; border: 2px solid #1e293b;}
        
        .product-link { color: #1e293b; text-decoration: none; font-weight: 900; font-size: 1.3em; text-transform: uppercase; transition: 0.2s; display: inline-block; margin-bottom: 5px;}
        .product-link:hover { color: #4f46e5; text-decoration: underline; } 
  
        .short-detail { color: #64748b; font-size: 0.95em; line-height: 1.5; max-width: 350px;}

        .action-buttons { display: flex; gap: 10px; flex-wrap: wrap;}
        .btn-action { text-decoration: none; font-weight: 800; font-size: 0.85rem; padding: 10px 15px; border-radius: 15px; transition: 0.2s; border: 3px solid #1e293b; display: inline-block; text-transform: uppercase;}
        
        .btn-edit { background-color: #fff; color: #1e293b; box-shadow: 3px 3px 0px #cbd5e1; }
        .btn-edit:hover { background-color: #1e293b; color: white; transform: translate(-2px, -2px); box-shadow: 5px 5px 0px #2dd4bf; border-color:#1e293b;}
        
        .btn-delete { background-color: #a5b4fc; color: #1e293b; box-shadow: 3px 3px 0px #1e293b; }
        .btn-delete:hover { background-color: #6366f1; color: white; transform: translate(-2px, -2px); box-shadow: 5px 5px 0px #1e293b; }
        
        .price-text { font-size: 1.5rem; font-weight: 900; color: #4f46e5; }
    </style>
</head>
<body>

<div class="container">
    
    <div class="welcome-marquee">
        <marquee behavior="alternate" scrollamount="3">
             Welcome to  Shop - The Cutest Perfume Inventory in the World! 
        </marquee>
    </div>

    <div class="header-row">
        <h2> Inventory List</h2>
        <a href="../crud/create_pre.php" class="btn-add">➕ Add New Product</a>
    </div>

    <?php include 'search_form.php'; ?>

    <table>
        <thead>
            <tr>
                <th width="12%">Photo</th>
                <th width="43%">Product Details</th>
                <th width="25%">Price / Stock</th>
                <th width="20%">Manage</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $search = isset($_GET['search']) ? $_GET['search'] : "";
            if ($search != "") {
                $sql = "SELECT * FROM Product WHERE productname LIKE ? OR detail LIKE ? ORDER BY id DESC";
                $stmt = $pdo->prepare($sql);
                $stmt->execute(["%$search%", "%$search%"]);
            } else {
                $stmt = $pdo->query("SELECT * FROM Product ORDER BY id DESC");
            }

            if ($stmt->rowCount() == 0) {
                echo "<tr><td colspan='4' style='text-align:center; padding:40px; color:#ff85a2; font-size:1.2rem; font-weight:bold;'>Oops! No items found.</td></tr>";
            }

            while ($row = $stmt->fetch()) {
                $imgShow = $row['img'] ? $row['img'] : "https://via.placeholder.com/150/ffe6ea/ff5c8d?text=No+Pic";
                $fda = !empty($row['fda_num']) ? "<span class='badge'>FDA: {$row['fda_num']}</span>" : "";
                $vol = !empty($row['volume']) ? "({$row['volume']})" : "";
                
                $detailFull = $row['detail'];
                $detailShow = (mb_strlen($detailFull) > 60) ? mb_substr($detailFull, 0, 60) . "..." : $detailFull;
                
                echo "<tr>";
                echo "<td><img src='{$imgShow}' class='product-img'></td>";
                echo "<td>
                        <a href='view.php?id={$row['id']}' class='product-link'>{$row['productname']}</a> <span style='color:#ff85a2;'>$vol</span>
                        <div class='short-detail'>{$detailShow}</div>
                        $fda
                      </td>";
                echo "<td>
                        <div style='font-weight:bold; font-size:1.2em; color:#ff5c8d;'>฿" . number_format($row['price'], 2) . "</div>
                        <div style='color:#888; font-size:0.9em;'>Qty: <span style='font-weight:bold; color:#555;'>" . number_format($row['stock']) . "</span> items</div>
                      </td>";
                echo "<td>
                        <div class='action-buttons'>
                            <a href='../crud/edit_pre.php?id={$row['id']}' class='btn-action btn-edit'>EDIT</a>
                            <a href='../crud/delete.php?id={$row['id']}' class='btn-action btn-delete' onclick=\"return confirm('Are you sure you want to delete this? ');\"> DEL</a>
                        </div>
                      </td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>