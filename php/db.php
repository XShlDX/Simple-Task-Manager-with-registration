<?php
session_start();

$conn = new mysqli("localhost", "root", "", "todolist");

if ($conn->connect_error) {
    die("Қосылым қатесі: " . $conn->connect_error);
}
?>