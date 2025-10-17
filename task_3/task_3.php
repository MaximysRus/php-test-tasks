<?php
try {
    $pdo = new PDO("mysql:host=localhost;dbname=db;charset=utf8", "user", "pass");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $sql = "SELECT * FROM product";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($products as $row) {
        echo $row['name'] . "\n";
    }
    
} catch (PDOException $e) {
    error_log("Ошибка базы данных: " . $e->getMessage());
}