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
        <h2>Инструкция</h2>
        <div class="instr">
            <p>Чтобы начать читать статьи о музыке нужно нажать левой кнопкой мыши на кнопку верхней панели "Статьи" и перейти на ту статью, котора вам интересна.</p>
            <p>Применяйте фильтры чтобы отобразить только ту категорию статей, которая вас интересует.</p>
            <p>В некоторых статьях есть возможность послушать инструмент через плеер, который выглядит следующим образом:</p>
            <img src="img/sample.png" width="300">
            <p>Во время регистрации укажите свою email почту, имя и пароль.</p>
            <p>Чтобы начать создавать свои статьи или оставлять свой отзывы на сайте, нужно войти в аккаунт, перейдя по кнопке "Войти" и указав логин и пароль, указанные при регистрации</p>
            <p>Переход на страницу регистрации находится на страницу входа под формой</p>
        </div>
        <footer>
            <img src="img\yellow-flowing-music-notes-black-background-vector.jpg">
        </footer>
    </body>
</html>