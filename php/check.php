<?php
include "db.php";

if(!isset($_SESSION['user'])){
    header("Location: ../pages/login.html");
    exit();
}

$user = $_SESSION['user'];
?>