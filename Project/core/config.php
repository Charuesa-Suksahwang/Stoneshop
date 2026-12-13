<?php
$servername = "localhost";
$username   = "std6730202602"; 
$password   = "z9Y!Ln0J";      
$dbname     = "it_std6730202602"; 

try {
    $pdo = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) { 
    die("Connection failed: " . $e->getMessage()); 
}
?>