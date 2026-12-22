<?php require("includes/bd.php");
require("includes/connection.php");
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
            <?php if (isset($UID)) {
                print '<li><a href="profile.php">Профиль</a></li>';
            } else {
                print '<li><a href="login.php">Войти</a></li>';
            }?>
        </ul>
        <div>
            <h4><a href="instruction.php">Инструкция к сайту</a></h4>
            <h4><a href="partners.php">Наши партнёры</a></h4>
            <h4><a href="otzivi.php">Отзывы на сайт</a></h4>
            <h4><a href="feedback.php">Оставьте свой отзыв о работе сайта, это важно</a></h4>
            <h4><a href="https://t.me/musicsitesup">Пишите в чат поддержки, если появились проблемы с работой сайта</a></h4>
        </div>
        <footer>
            <img src="img\yellow-flowing-music-notes-black-background-vector.jpg">
        </footer>
    </body>
</html>