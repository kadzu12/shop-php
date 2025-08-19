<?php
require "connectdb.php";

$loginn = $_POST['loginn'];
$email = $_POST['email'];
$pass= $_POST['pass'];
$password = password_hash($password, PASSWORD_DEFAULT);

$query = "INSERT INTO users (loginn, email, pass) VALUES (?, ?, ?)";
$result = mysqli_query($conn, $query);

if ($result) {
    echo "<script>
    alert(\"Вы зарегистрированы!\");
    location.href='index.php';
    </script>";
} else {
    echo "Ошибка при регистрации";
}
?>