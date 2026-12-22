<?php $UID = (int)$UID;?>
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
            <?php if (isset($UID)) {
                print '<li><a href="profile.php">Профиль</a></li>';
            } else {
                print '<li><a href="login.php">Войти</a></li>';
            }?>
        </ul>
        <div>
            <h3>Альбом "Романсы русских композиторов XIX века"</h3>
            <div class="choose">
                <div class="instr">
                    <h3>Составитель - Лидия Парамонова</h3>
                    <p>Альбом, составленный Лидией Парамоновой, посвящённый романсам таких известных музыкантов как А.Алябьев, А.Варламов и А.Гурилёв, содержащий в себе самые популярные романсы от них.</p>
                    <p><a href="альбомммммм продукт.pdf" download>Скачать альбом</a></p>
                </div>
            </div>
        </div>
        <footer>
            <img src="img\yellow-flowing-music-notes-black-background-vector.jpg">
        </footer>
    </body>
</html>