<?php require_once("includes/connection.php");
require("includes/bd.php");
require("includes/check.php");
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
        <div class="formes">
            <h2>Вы точно хотите удалить аккаунт?</h2>
            <form method="post">
                <p class="submit"><input class="button" name="delete" type= "submit" value="Да"></p>
            </form>
        </div>
        <?php
        if (isset($_POST["delete"])) {
            $sql = 'DELETE FROM `users` WHERE `iduser` = "'. $UID. '"';
            $sql1 = 'DELETE FROM `article` WHERE `autor` = "'. $UID. '"';
            $result = mysqli_query($link, $sql1);
            $result1 = mysqli_query($link, $sql1);
            session_destroy();
            if ($result == true && $result1 == true) {
                print 'Пользователь успешно удалён';
            }
        }
        ?>
    <footer>
        <img src="img\yellow-flowing-music-notes-black-background-vector.jpg">
    </footer>
    </body>
</html>
