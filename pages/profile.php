<?php
include "../php/check.php";

$res = $conn->query("SELECT login FROM users WHERE id='$user'");
$data = $res->fetch_assoc();

if(isset($_POST['login'])){
    $login = $_POST['login'];
    $conn->query("UPDATE users SET login='$login' WHERE id='$user'");
}

if(isset($_POST['password'])){
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $conn->query("UPDATE users SET password='$pass' WHERE id='$user'");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Профиль</title>
    <link rel="stylesheet" href="../css/profile.css">
</head>
<body>
    <div class="main">
        <header>
            <div class="prof">Профиль</div>
            <a href="list.php" class="back"><</a>
        </header>
        <div class="settings">

        <p>Сіздің логиніңіз: <?php echo $data['login']; ?></p>
        <form method="POST">
            <input type="text" name="login" placeholder="Жаңа логин" class="newLog"/>
            <input type="submit" value="Сақтау" class="nLog-btn"/>
        </form>

        <form method="POST">
            <input type="text" name="password" placeholder="Жаңа пароль" class="newPass"/>
            <input type="submit" value="Сақтау" class="nPass-btn"/>
        </form>

        </div>
</body>
</html>