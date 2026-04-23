<?php
include "../php/check.php";

if(isset($_POST['add'])){
    $text = $_POST['text'];
    $date = $_POST['date'];

    $conn->query("INSERT INTO tasks (user_id,text,date) VALUES ('$user','$text','$date')");

    header("Location: list.php");
    exit();
}

if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $conn->query("DELETE FROM tasks WHERE id='$id'");

    header("Location: list.php");
    exit();
}

if(isset($_POST['edit'])){
    $id = $_POST['id'];
    $text = $_POST['text'];
    $date = $_POST['date'];

    $conn->query("UPDATE tasks SET text='$text', date='$date' WHERE id='$id'");

    header("Location: list.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TO DO LIST</title>
    <link rel="stylesheet" href="../css/list.css">
</head>
<body>
    <div class="popup" id="popup">
        <div class="popup-box">
            <h3>Әрекет</h3>

            <button id="deleteBtn">Жою</button>
            <button id="editBtn">Өзгерту</button>

            <div class="edit-area" id="editArea">
                <input type="text" id="editText" placeholder="Жаңа мәтін">
                <input type="date" id="editDate">
                <button id="saveBtn" type="button">Сақтау</button>
            </div>

            <button id="closeBtn">Жабу</button>
        </div>
    </div>
    <div class="main">
        <aside class="bar">
            <div class="asIcToDo">
                <img src="../photos/icontodo.svg"/>
            </div>
            <div class="tasks-hidden">
                <div class="task-hidden" id="t1">Жос</div>
                <div class="task-hidden" id="t2">Бүг</div>
                <div class="task-hidden" id="t3">Өтк</div>
            </div>
        </aside>
        <div class="list">
            <ul class="today">
            <?php
            $res = $conn->query("SELECT * FROM tasks WHERE user_id='$user'");

            while($t = $res->fetch_assoc()){
                $class = $t['completed'] ? "done" : "";

                echo "<li class='$class' data-id='{$t['id']}' data-date='{$t['date']}'>
                    <span class='task-text'>{$t['text']}</span>
                    <div class='datelist'>{$t['date']}</div>
                </li>";
            }
            ?>
            </ul>
            <div class="add">
                <div class="add-btn">+</div>
                <div class="addbox">
                </div>
            </div>
        </div>
        <div class="menu-block">
            <div class="menu">
                <div class="photo-menu">
                    <img class="menu-btn" src="../photos/menu.png"/>
                </div>
                <a class="profile-btn" href="profile.php">Profile</a>
                <a class="exit-btn" href="../index.html">Exit</a>
            </div>
        </div>
    </div>
    <script src="../js/script.js"></script>
</body>
</html>