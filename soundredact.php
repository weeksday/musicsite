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
        <h2>Инструменты работы со звуком</h2>
        <div class="choose">
            <div class="instr">
                <h3>Компрессор</h3>
                <p>Компрессор - инструмент для сжатия звука, уменьшает разницу между тихими и громкими звуками</p>
                <br/>
                <img src="img/compressor.jpg" width="700">
                <br/>
                <p>До: <audio src="audio/clean.mp3" controls></audio></p>
                <p>После: <audio src="audio/comp.mp3" controls></audio></p>
            </div>
            <div class="instr">
                <h3>Эквалайзер</h3>
                <p>Эквалайзер - инструмент для коррекции громкости в зависимости от частоты</p>
            </div>
            <div class="instr">
                <h3>Ревербератор</h3>
                <p>Ревербератор - инструмент для создания эффекта эха</p>
                <br/>
                <img src="img/reverb.jpg" width="700">
                <br/>
                <p>До: <audio src="audio/clean.mp3" controls></audio></p>
                <p>После: <audio src="audio/reverb.mp3" controls></audio></p>
            </div>
            <div class="instr">
                <h3>Дисторшн</h3>
                <p>Дисторшн - инструмент, создающий эффект сильного ограничения звука по громкости</p>
                <br/>
                <img src="img/dist.jpg" width="700">
                <br/>
                <p>До: <audio src="audio/clean.mp3" controls></audio></p>
                <p>После: <audio src="audio/dist.mp3" controls></audio></p>
            </div>
        </div>
        <div class="knopki">
            <a href="userotziv.php?BOOKID=3">
                <button>
                    <p>Отзывы</p>
                </button>
            </a>
            <a href="writeotziv.php?BOOKID=3">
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