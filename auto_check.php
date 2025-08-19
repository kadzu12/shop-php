<?php
require "connectdb.php";

$loginn = $_POST['loginn'];
$pass = $_POST['pass'];

$query_user = mysqli_query($conn, "SELECT * FROM users
JOIN role c ON users.id_role = c.id_role
WHERE loginn='$loginn' AND pass='$pass' ");

if (mysqli_num_rows($query_user) > 0) {
    $user = mysqli_fetch_assoc($query_user);
    if ($user['id_role'] == 2) { 
        echo "<script>
        alert(\"Добро пожаловать.\");
        location.href = 'main.php';
        </script>";
    } elseif ($user['id_role'] == 1) { 
        echo "<script>
        alert(\"Добро пожаловать, администратор.\");
        location.href = 'admin_user.php';
        </script>";
    }
} else {
    echo "<script>
    alert(\"$loginn, $pass.\");
    alert(\"Данные введены неверно.\");
    location.href='index.php';
    </script>";
}
?>
