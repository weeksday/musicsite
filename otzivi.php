<?php
require("includes/connection.php");
require("includes/bd.php");
$UID = (int)$UID;?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styles.css">
    <title>musicsite</title>
</head>
<body>
<h1>Музыкальный сайт</h1>
    <ul class="menu-main">
        <li><a href="articles.php">Статьи</a></li>
        <li><a href="index.php">Меню сайта</a></li>
        <?php
        if (isset($UID)) {
            print '<li><a href="profile.php">Профиль</a></li>';
        } else {
            print '<li><a href="login.php">Войти</a></li>';
        }
        ?>
    </ul>
    <h2>Отзывы</h2>
    <ul class="menu-main">
    <?php
    $sql1 = 'SELECT * FROM `feedback`';
    $result1 = mysqli_query($link, $sql1);
    if ($result1 == false) {
        print("Произошла ошибка при выполнении запроса");
    }
    else {
        while($row1 = mysqli_fetch_assoc($result1)) {
            if ($row1["rate"] == '2') {
                $rate = 'Плохо (2)';
            } elseif ($row1["rate"] == '3') {
                $rate = 'Не хорошо (3)';
            } elseif ($row1["rate"] == '4') {
                $rate = 'С небольние недочётами (4)';
            } else {
                $rate = 'Всё в порядке (5)';
            }
            $sqlus = 'SELECT * FROM `users` WHERE `iduser` = "'. $row1["iduser"]. '"';
            $resultus = mysqli_query($link, $sqlus);
            $rowus = mysqli_fetch_assoc($resultus);
            print '<li>
                <div class="choise">
                    <h4>Текст отзыва</h4>
                    <h5>'. $row1["text"]. '</h5>
                    <h4>Оценка</h4>
                    <h5>'. $rate. '</h5>
                    <h4>Автор</h4>
                    <h5>'. $rowus["username"] .'</h5>
                </div>
            </li>';
        }
    }
    ?>
    </ul>
    <footer>
        <img src="img\yellow-flowing-music-notes-black-background-vector.jpg">
    </footer>
</body>
</html>