<?php
require("includes/bd.php");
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
        <style>
            body{
                background: url(/img/Скриншот\ 24-02-2025\ 194121.jpg);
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
        <h2>Фортепиано</h2>
        <div class="choose">
            <div class="instr">
                <p>Фортепиано - клавишный струнный инструмент с горизонтальным (рояль) или вертикальным (пианино) расположением струн</p>
                <h3>Клавиатура фортепиано</h3>
                <img src="img/piano.jpg" width="800">
                <h3>Счисление пальцев при игре на фортепиано</h3>
                <p>Пальцы на каждой руке считаются от первого пальца (большого) до пятого (мизинца)</p>
                <img src="img/fingpiano.jpg" width="800">
                <p>Вы можете сыграть на данном инструменте онлайн, перейдя по <a href="https://www.onlinepianist.com/virtual-piano">этой ссылке</a></p>
            </div>
        </div>
        <div class="knopki">
            <a href="userotziv.php?BOOKID=2">
                <button>
                    <p>Отзывы</p>
                </button>
            </a>
            <a href="writeotziv.php?BOOKID=2">
                <button>
                    <p>Написать свой отзыв</p>
                </button>
            </a>
        </div>
        <footer>
            <img src="img\yellow-flowing-music-notes-black-background-vector.jpg">
        </footer>
    </body>
</html>