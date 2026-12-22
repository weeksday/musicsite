<?php require("includes/connection.php");
require("includes/bd.php");
require("includes/check.php");
$BOOKID = (int)$_GET["BOOKID"];
$UID = (int)$UID;
$sqlcheck = 'SELECT * FROM `otzivi` WHERE idbook = "'. $BOOKID. '" AND iduser = "'. $UID. '"';
$resultcheck = mysqli_query($link, $sqlcheck);
$rowcheck = mysqli_fetch_assoc($resultcheck);
if ($resultcheck == false) {
    print "Произошла ошибка при выполнении запроса";
}?>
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
        <h2>Оставить отзыв</h2>
        <form method="post">
            <p>Текст отзыва</p>
            <textarea name="text" type="text"><?php print htmlspecialchars($rowcheck["text"] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
            <br/>
            <select name="select">
                <option value="2" <?php if ($rowcheck["rate"] == '2'){print 'selected';}?>>Плохо (2)</option>
                <option value="3" <?php if ($rowcheck["rate"] == '3'){print 'selected';}?>>Не хорошо (3)</option>
                <option value="4" <?php if ($rowcheck["rate"] == '4'){print 'selected';}?>>С небольние недочётами (4)</option>
                <option value="5" <?php if ($rowcheck["rate"] == '5'){print 'selected';}?>>Всё в порядке (5)</option>
            </select>
            <p class="submit"><input class="button" type= "submit" value="Сохранить отзыв"></p>
            <?php
            if (!empty($_POST)) {
                $text = mysqli_real_escape_string($link, $_POST["text"]);
                $rate = (int)$_POST["select"]; 
                if ($link == false){                                            //чекаем подключение
                    print("Ошибка: Невозможно подключиться к MySQL " . mysqli_connect_error());
                } else{                                                           //и если в полях всё хорошо, то ищем пользователя и сверяем данные
                    if (isset($rowcheck["iduser"])){
                        $sqlfeed = 'UPDATE `otzivi` SET `iduser` = "'. $UID. '", `rate` = "'. $rate.'", `text` = "'. $text. '" WHERE `idotziv` = "'. (int)$rowcheck["idotziv"]. '"';
                        $resultfeed = mysqli_query($link, $sqlfeed);
                        if ($resultfeed == false) {
                            print("Произошла ошибка при выполнении запроса.");
                        } else {
                            print("Отзыв изменён.");
                        }
                    } else{
                        $sqlfeed = 'INSERT INTO `otzivi`(`iduser`, `text`, `rate`, `idbook`) VALUES ("'. $UID. '", "'. $text. '", "'. $rate. '", "'. $BOOKID. '")';
                        $resultfeed = mysqli_query($link, $sqlfeed);
                        if ($resultfeed == false) {
                            print("Произошла ошибка при выполнении запроса.");
                        } else {
                            print("Отзыв создан.");
                        }
                    }
                }
            }
            ?>
        </form>
    </div>
    <footer>
        <img src="img\yellow-flowing-music-notes-black-background-vector.jpg">
    </footer>
</body>
</html>