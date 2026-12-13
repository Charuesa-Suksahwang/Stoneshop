<?php require_once '../core/config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title> Add New Scent </title>
    <link href="https://fonts.googleapis.com/css2?family=Mali:wght@400;600;700&display=swap" rel="stylesheet">
    <style>

        body, html {
            cursor: url('https://cur.cursors-4u.net/cursors/cur-11/cur1054.cur'), auto !important;
        }
        
        a, button, input, select, textarea { 
            cursor: url('https://cur.cursors-4u.net/cursors/cur-11/cur1054.cur'), pointer !important; 
        }

        body, html {
            font-family: 'Mali', cursive;
            background-color: #f1f5f9;
            background-image: radial-gradient(#cbd5e1 2px, transparent 2px);
            background-size: 20px 20px;
            color: #1e293b;
            
        }

        .container { 
            background-color: rgba(255, 255, 255, 0.95); 
            max-width: 550px; 
            margin: 20px auto; 
            padding: 35px; 
            border: 3px solid #1e293b; 
            border-radius: 25px; 
            box-shadow: 8px 8px 0px #6366f1; 
        }

        h2 { color: #1e293b; text-align: center; font-size: 1.6rem; margin-bottom: 25px; text-transform: uppercase; font-weight: 900; letter-spacing: 1px;}
        
        .btn-back { display: inline-block; color: #64748b; text-decoration: none; font-weight: bold; border: 2px solid #cbd5e1; padding: 5px 15px; border-radius: 10px; margin-bottom: 20px; transition: 0.2s; font-size: 0.85rem;}
        .btn-back:hover { background: #1e293b; color: #2dd4bf; border-color: #1e293b; }

        label { display: block; margin-top: 15px; font-weight: 800; color: #4f46e5; font-size: 0.95rem; text-transform: uppercase;}
        input, textarea { 
            width: 100%; padding: 12px; margin: 5px 0; 
            border: 2px solid #cbd5e1; border-radius: 15px; 
            box-sizing: border-box; font-family: 'Mali'; outline: none;
            transition: 0.3s; background-color: #f8fafc;
        }
        input:focus, textarea:focus { border-color: #6366f1; background-color: #fff; box-shadow: 4px 4px 0px #e0e7ff; }

        .btn-submit { 
            background-color: #1e293b; color: #2dd4bf; padding: 15px; 
            border: 3px solid #1e293b; width: 100%; border-radius: 30px; 
            font-weight: 900; font-size: 1.1rem; margin-top: 25px; 
            box-shadow: 5px 5px 0px #6366f1; transition: 0.3s; letter-spacing: 1px;
        }
        .btn-submit:hover { transform: translate(-2px, -2px); box-shadow: 7px 7px 0px #2dd4bf; background: #2dd4bf; color: #1e293b; }
        .row { display: flex; gap: 15px; } .col { flex: 1; }
    </style>
</head>
<body>
<div class="container">
    <a href="../views/list.php" class="btn-back">← BACK TO LIST</a>
    <h2>➕ Add New Scent</h2>

    <form method="POST" action="create_save.php" enctype="multipart/form-data">
        <label>Scent Name</label>
        <input type="text" name="productname" placeholder="E.g. Cyber Mint Core..." required>
        
        <div class="row">
            <div class="col"><label>Reg No. (FDA)</label><input type="text" name="fda_num"></div>
            <div class="col"><label>Volume</label><input type="text" name="volume" placeholder="e.g. 50ml" required></div>
        </div>

        <div class="row">
            <div class="col"><label>Price (฿)</label><input type="number" step="0.01" name="price" required></div>
            <div class="col"><label>Stock Qty</label><input type="number" name="stock" required></div>
        </div>

        <label>Scent Profile</label>
        <textarea name="detail" rows="3" placeholder="Describe the vibe..."></textarea>

        <label>Image Link (URL)</label>
        <input type="text" name="img_url" placeholder="http://...">
        
        <p style="text-align:center; font-size:0.75rem; margin:10px 0; color:#94a3b8; font-weight:bold;">-- OR UPLOAD PHOTO --</p>
        <input type="file" name="img_upload" accept="image/*" style="border:none; padding:0; background:transparent;">
        
        <button type="submit" class="btn-submit">SAVE TO COLLECTION</button>
    </form>
</div>
</body>
</html>