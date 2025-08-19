<?php
require "connectdb.php";

$query = "SELECT * FROM users";
$result = mysqli_query($conn, $query);

$user_id = $_POST['id_user'];
$action = $_POST['action'];

if ($action == 'ToBblock'){
    $new_status = 2;
}
if ($action == 'ToUnlock'){
    $new_status = 1;
}
$update_query = "UPDATE users SET id_status = '$new_status'
                    WHERE id_user = '$user_id'";
if (mysqli_query($conn, $update_query)){
    echo "<script>
        alert(\"Статус обновлен.\");
        </script>";
}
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
            </ul>
        </nav>
    </header>
    <table>
        <tr>
            <th>ID</th>
            <th>Логин</th>
            <th>Email</th>
            <th>Имя</th>
            <th>Действия</th>
        </tr>
        <?php while ($user = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?= $user['id_user'] ?></td>
                <td><?= $user['loginn'] ?></td>
                <td><?= $user['email'] ?></td>
                <td><?= $user['name_user'] ?></td>
                <td>
                    <?php if ($user['id_status'] == 1): ?>
                                <button type="submit" name="action" value="ToBlock">Заблокировать</button>
                            <?php else: ?>
                                <button type="submit" name="action" value="ToUnlock">Разблокировать</button>
                            <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
