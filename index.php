<?php
	session_start();
	// if (isset($_SESSION['user_id'])) {
	// 	header("Location: main.php");
	// }
?>

<!DOCTYPE html>
<html>
<head>
	<title>Авторизация</title>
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
	<form action="auto_check.php" method="post">
		<h1>Авторизация</h1>
		<label for="loginn">Логин или электронная почта:</label>
		<input type="text" name="loginn" id="loginn" required><br>
		<label for="pass">Пароль:</label>
		<input type="password" name="pass" id="pass" required><br>
		<button type="submit">Войти</button>
	    <p>Нет аккаунта? <a href="reg.php">Зарегистрироваться</a></p>
	</form>
</body>
</html>