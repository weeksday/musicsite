<?php require_once("includes/connection.php"); 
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
        <style>
            div.choise{
                height: 150px;
            }
        </style>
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
        <h2>Наши партнёры</h2>
        <ul class="menu-main">
            <li>
                <a href="lidinproject.php" class="choise">
                    <div class="choise"">
                        <h4>Название</h4>
                        <h5>Романсы А.Алябьева, А.Варламова и А.Гурилёва</h5>
                        <h4>Составитель</h4>
                        <h5>Лидия Парамонова</h5>
                    </div>  
                </a>
            </li>
        </ul>
        <footer>
            <img src="img\yellow-flowing-music-notes-black-background-vector.jpg">
        </footer>
    </body>
</html>