<?php
require "connectdb.php";

$query = "SELECT * FROM product";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        header {
            background-color: rgb(246, 234, 218);
            color: #fff;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
        }
        header nav {
            display: flex;
            list-style: none;
            margin: 0;
            padding: 0;
        }
        header nav li {
            margin-left: 20px;
        }
        header nav a {
            color: #fff;
            text-decoration: none;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        button {
            background-color: #333;
            color: #fff;
            border: none;
            border-radius: 5px;
            padding: 5px 10px;
            cursor: pointer;
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <header>
        <nav>
            <ul>
                <li><a href="admin_user.php">Пользователи</a></li>
                <li><a href="admin_product.php">Продукты</a></li>
                <li><a href="admin_add_product.php">Добавить продукт</a></li>
            </ul>
        </nav>
    </header>
    <table>
        <tr>
            <th>ID</th>
            <th>Название</th>
            <th>Цена</th>
            <th>Описание</th>
            <th>Действия</th>
        </tr>
        <?php while ($product = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?= $product['id_product'] ?></td>
                <td><?= $product['name_product'] ?></td>
                <td><?= $product['cost'] ?></td>
                <td><?= $product['description'] ?></td>
            </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>