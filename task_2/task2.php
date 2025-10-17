<?php
$filename = __DIR__ . '\\product.csv';
$products = [];

if (($handle = fopen($filename, 'r')) !== FALSE) {
    $headers = fgetcsv($handle, 1000, ';');
    while (($data = fgetcsv($handle, 1000, ';')) !== FALSE) {
        $products[] = [
            'name' => $data[0],
            'art' => $data[1],
            'price' => $data[2],
            'quantity' => $data[3]
        ];
    }
    fclose($handle);
}

function ask($question, $isNumeric = false)
{
    echo "$question \n";
    $result = trim(fgets(STDIN));
    if (!$isNumeric) {
        return $result;
    } else {
        return is_numeric($result) ? $result : die('Ошибка ввода');
    }
}

$name = ask("Введите название");
$art = ask("Введите артикул");
$price = ask("Введите цену");
$quantity = ask("Введите колличество");


$exitsProduct = array_filter($products, fn($a) => $a['name'] == $name && $a['art'] == $art);

print_r($exitsProduct);

if (!empty($exitsProoduct)) {
    echo "Продукт существует обновляем его информацию\n";
    safePdoSqlRequest($name, $art, $price, $quantity, true);
} else {
    echo "Добавляем новый продукт\n";
    safePdoSqlRequest($name, $art, $price, $quantity);
}

function safePdoSqlRequest($name, $art, $price, $quantity, $isUpdate = false)
{
    try {
        $pdo = new PDO("mysql:host=localhost;dbname=test_db;charset=utf8", "username", "password");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $sql = $isUpdate ?
            "UPDATE product SET price = :price, quantity = :quantity 
                    WHERE name = :name AND art = :art" :
            "INSERT INTO product (name, art, price, quantity) 
                    VALUES (:name, :art, :price, :quantity)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':name' => $name,
            ':art' => $art,
            ':price' => $price,
            ':quantity' => $quantity
        ]);

        $message = $isUpdate ? 'Успешно обновлено' : 'Успешно добавлена запись';
        $rowCount = $stmt->rowCount();
        echo "$message\n Количество записей: $rowCount\n";
    } catch (PDOException $e) {
        echo "Ошибка базы данных: " . $e->getMessage();
    }
}