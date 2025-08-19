<?php
if (isset($_POST['submit'])) {
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Регистрация</title>
    <style>
        form {
            padding: 20px;
            border-radius: 5px;
            display:flex;
            width: 300px;
            height: auto;
            margin: 0 auto;
            flex-direction: column;
            border:1px solid gray;
            background-color: #fff;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.5);
            gap: 8px;
        }
        body{
            background-color: rgb(246, 234, 218);
            justify-content: center;
            align-items: center; 
            height: 100vh;
        }
        form *{
            font-family: Arial, sans-serif;
            font-weight: bold;
            font-size:10px;

        }
        form select{
            flex-grow: 1;
        }
        form input{
            border-radius:3px;
            border:0.01px solid black;
            height: 20px;
            width: 100%;
        }
        button {
            width: 100%;
            padding: 8px;
            background-color: #007bff;
            color: #fff;
            border: none;
            cursor: pointer;
        }
        .error {
            color: red;
            display: none;
        }
    </style>
</head>
<body>
    <form action="reg_check" method="post">
        <h1>Регистрация</h1>
        <label for="name">Имя:</label>
        <input type="text" name="name" id="name"><br>
        <label for="loginn">Логин:</label>
        <input type="text" name="loginn" id="loginn"><br>
        <label for="password">Пароль:</label>
        <input type="pass" name="pass" id="pass"><br>
        <button type="submit" name="submit">Зарегистрироваться</button>
        <p>Уже есть аккаунт? <a href="auto.php">Войти</a></p>
    </form>
</body>
</html>