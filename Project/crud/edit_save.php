<?php
require_once '../core/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $id = $_POST['id'];
    $productname = $_POST['productname'];
    $fda_num = $_POST['fda_num'];
    $price = $_POST['price'];
    $volume = $_POST['volume'];
    $stock = $_POST['stock'];
    $detail = $_POST['detail'];
    $img_path = $_POST['existing_img'];
    $img_url = $_POST['img_url'];

    if(isset($_FILES['img_upload']) && $_FILES['img_upload']['error'] === UPLOAD_ERR_OK){
        $uploadDir = '../storage/uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        $fileName = uniqid('perfume_',true).'.'. pathinfo($_FILES['img_upload']['name'], PATHINFO_EXTENSION);
        if(move_uploaded_file($_FILES['img_upload']['tmp_name'], $uploadDir . $fileName)){
            $img_path = '../storage/uploads/' . $fileName;
        }
    } elseif(!empty($img_url)){
        $img_path = $img_url;
    }

    try{
        $sql = "UPDATE Product SET productname=?, detail=?, price=?, Volume=?, stock=?, fda_num=?, img=? WHERE id=?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$productname, $detail, $price, $volume, $stock, $fda_num, $img_path, $id]);
        
        header("Location: ../views/list.php");
        exit();
    } catch (PDOException $e) { echo "Error:" . $e->getMessage();}
}
?>