<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

require_once __DIR__ . '/core/config.php';

if (!function_exists('h')) {
    function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
}


$BASE = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
if ($BASE === '') { $BASE = '/'; }

function u(string $path) : string {
    global $BASE;
    $prefix = ($BASE === '/') ? '' : $BASE; 
    $path   = '/' . ltrim($path, '/');
    return $prefix . $path;
}


$stmt = $pdo->query("
    SELECT 
        ID AS id,
        productname,
        detail,
        price,
        img,
        product_type,
        size,
        git,
        report_num
    FROM products
    ORDER BY ID DESC
");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);


$q        = trim($_GET['q'] ?? '');
$sort     = $_GET['sort'] ?? 'new';
$per_page = (int)($_GET['per_page'] ?? 20);
if (!in_array($per_page, [10,20,50], true)) { $per_page = 20; }
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Product List</title>
  <style>
    body { 
      font-family: system-ui, Tahoma, sans-serif; 
      margin: 20px; 
      background: #e4d8fa;
      color: #222;
      padding-top: 86px;
    }
    .top-bar {
      position: fixed; top: 0; left: 0; right: 0;
      width: 100%; height: 70px; background-color: #efbf9a;
      display: flex; justify-content: space-between; align-items: center;
      padding: 0 48px; z-index: 9999; box-shadow: 0 2px 6px rgba(0,0,0,0.2);
      box-sizing: border-box; gap: 16px;
    }
    .top-bar a { 
      text-decoration: none; background: #1976d2; color: #fff; 
      padding: 8px 14px; border-radius: 6px; white-space: nowrap;
    }
    .top-bar a:hover { background: #0a5cad; }
    .top-bar b {
      color: #6a4d0b; font-style: italic; font-size: 30px; font-weight: bold;
      padding-right: 16px; white-space: nowrap;
    }
    .search-form { display: flex; align-items: center; gap: 8px; margin-left: auto; }
    .search-form input[type="text"],
    .search-form select {
      height: 36px; padding: 0 10px; border: 1px solid #cdb79f; border-radius: 8px; 
      background: #fff; box-sizing: border-box;
    }
    .search-form input[type="text"] { width: 360px; }
    .search-form button {
      height: 36px; padding: 0 14px; background: #1976d2; color: #fff; border: none; 
      border-radius: 8px; cursor: pointer; white-space: nowrap;
    }
    .search-form button:hover { background: #0a5cad; }
    .page {
      max-width: 1100px; margin: 24px auto; background: #fff; border-radius: 12px;
      box-shadow: 0 6px 18px rgba(0,0,0,.08); padding: 20px;
    }
    h2 { margin: 0 0 12px 0; }
    table { width: 100%; border-collapse: collapse; margin-top: 16px; background: #fff; border-radius: 10px; overflow: hidden; }
    thead { background: #f7f7f7; }
    th, td { border: 1px solid #e0e0e0; padding: 10px; vertical-align: top; font-size: 14px; background: #fff; }
    img.thumb { width: 90px; height: 90px; object-fit: cover; border-radius: 6px; display: block; }
    .muted { color: #777; }
    .num { text-align: right; white-space: nowrap; }
    .right { margin-left: auto; display: flex; align-items:center; gap: 8px; }
  </style>
</head>
<body>

  <div class="top-bar">
  
    <div style="display:flex; align-items:center; gap:16px;">
      <b>ELYSIAN StoneShope</b>
    </div>

 
    <div class="right">
      <?php if (empty($_SESSION['admin_logged_in'])): ?>
        <a href="<?= h(u('auth/login.php')) ?>">Login</a>
      <?php else: ?>
        <a href="<?= h(u('views/list.php')) ?>">Admin</a>
      <?php endif; ?>
    </div>
  </div>

  <div class="page">
    <h2>Product List</h2>
    
    <table>
      <thead>
        <tr>
          <th style="width:60px;">ID</th>
          <th style="width:110px;">Image</th>
          <th style="width:160px;">Name</th>
          <th style="width:160px;">Detail</th>
          <th style="width:140px;">Type</th>
          <th style="width:100px;">Size(mm.)</th>
          <th style="width:120px;">GIT Certificate</th>
          <th style="width:120px;">Report No.</th>
          <th style="width:120px;">Price</th>
        </tr>
      </thead>
      <tbody>
      <?php if (empty($rows)): ?>
        <tr>
          <td colspan="9" class="muted" style="text-align: center; padding: 20px;">
            No products yet.
          </td>
        </tr>
      <?php else: ?>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td>#<?= h($r['id'] ?? '') ?></td>
            <td>
              <?php if (!empty($r['img'])): ?>
                <img class="thumb" src="<?= h($r['img']) ?>" alt="<?= h($r['productname'] ?? 'Image') ?>">
              <?php else: ?>
                <span class="muted">—</span>
              <?php endif; ?>
            </td>
            <td><?= h($r['productname'] ?? '') ?></td>
            <td><?= nl2br(h($r['detail'] ?? '')) ?></td>
            <td><?= h($r['product_type'] ?? '') ?></td>
            <td><?= ($r['size'] === null || $r['size'] === '' ? '—' : h($r['size'])) ?></td>
            <td><?= (($r['git'] ?? '') === 'have' ? 'Have' : 'Not have') ?></td>
            <td><?= (($r['git'] ?? '') === 'have') ? h($r['report_num'] ?? '') : '—' ?></td>
            <td class="num"><?= ($r['price'] === null || $r['price'] === '' ? '—' : h($r['price'])) ?></td>
          </tr>
        <?php endforeach; ?>
      <?php endif; ?>
      </tbody>
    </table>
  </div>

</body>
</html>


exit(); 
?>