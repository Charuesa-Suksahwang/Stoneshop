<?php
require_once '../core/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productname = $_POST['productname'];
    $fda_num     = $_POST['fda_num'];
    $price       = $_POST['price'];
    $volume      = $_POST['volume'];
    $stock       = $_POST['stock'];
    $detail      = $_POST['detail'];
    $img_url     = $_POST['img_url'];
    $img_path    = ""; 

    if (isset($_FILES['img_upload']) && $_FILES['img_upload']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../storage/uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $fileName = uniqid('perfume_', true) . '.' . pathinfo($_FILES['img_upload']['name'], PATHINFO_EXTENSION);
        if (move_uploaded_file($_FILES['img_upload']['tmp_name'], $uploadDir . $fileName)) {
            $img_path = '../storage/uploads/' . $fileName;
        }
    } elseif (!empty($img_url)) {
        $img_path = $img_url;
    }

    if ($productname != "") {
        try {
            $sql = "INSERT INTO Product (productname, detail, price, volume, stock, img, fda_num) VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$productname, $detail, $price, $volume, $stock, $img_path, $fda_num]);
            
            header("Location: ../views/list.php"); 
            exit();
        } catch (PDOException $e) { echo "Error: " . $e->getMessage(); }
    }
}
?>