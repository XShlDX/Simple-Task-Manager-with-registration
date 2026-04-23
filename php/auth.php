<?php
include "db.php";

$action = $_GET['action'] ?? '';

if ($action == "register") {
    $login = $_POST['login'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $check = $conn->query("SELECT id FROM users WHERE login = '$login'");
    
    if ($check->num_rows > 0) {
        die("Қате: '$login' логині бар пайдаланушы бұрыннан бар. <a href='../pages/register.html'>Артқа</a>");
    } else {
        $conn->query("INSERT INTO users (login, password) VALUES ('$login', '$pass')");
        header("Location: ../pages/login.html");
        exit();
    }
}

if ($action == "login") {
    $login = $_POST['login'];
    $pass = $_POST['password'];

    $res = $conn->query("SELECT * FROM users WHERE login='$login'");
    $user = $res->fetch_assoc();

    if ($user && password_verify($pass, $user['password'])) {
        $_SESSION['user'] = $user['id'];
        header("Location: ../pages/list.php");
        exit();
    } else {
        echo "Дұрыс емес логин немесе құпия сөз. <a href='../pages/login.html'>Қайтадан байқап көріңіз</a>";
    }
}
?>