<?php
require_once '../core/config.php';

$id_to_delete = $_GET['delete_id'] ?? $_GET['id'] ?? null;

if ($id_to_delete) {
    try {
        $stmt = $pdo->prepare("DELETE FROM Product WHERE id = ?");
        $stmt->execute([$id_to_delete]);
    } catch (PDOException $e) {
  
        die("Error deleting record: " . $e->getMessage());
    }
}

header("Location: ../views/list.php"); 
exit();
?>