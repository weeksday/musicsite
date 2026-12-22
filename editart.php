<?php require("includes/connection.php");
require("includes/bd.php");
require("includes/check.php");
$idarticle = (int)$_GET["idarticle"];
$UID = (int)$UID;
$sqlarticle = 'SELECT * FROM `article` WHERE idarticle = '. $idarticle. 'AND `autor` = ' . $UID;
$resultarticle= mysqli_query($link, $sqlarticle);
$rowarticle = mysqli_fetch_assoc($resultarticle);
if (!$rowarticle) { die('Статья не найдена или нет доступа'); }
if ($rowarticle["theme"] == '1') {
    $arttheme = 'Новости';
} elseif ($rowarticle["theme"] == '2') {
    $arttheme = 'Музыкальные инструменты';
} elseif ($rowarticle["theme"] == '3') {
    $arttheme = 'Инструмены обработки звука';
} else {
    $arttheme = 'Нотная грамота';
}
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
            <li><a href="index.php">Инструкция</a></li>
            <?php
            if (isset($UID)) {
                print '<li><a href="profile.php">Профиль</a></li>';
            } else {
                print '<li><a href="login.php">Войти</a></li>';
            }
            ?>
        </ul>
        <div>
        <div class="formes">
            <h2>Редактирование статьи</h2>
            <form method="post">
                <p>Название статьи</p>
                <input type="text" name="title" value="<?= htmlspecialchars($rowarticle["title"] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                <p>Тема</p>
                <select name="theme" selected="<?php print $arttheme; ?>">
                    <option value="0">Выберите вариант ответа</option>
                    <option value="1" <?php if ($rowarticle["theme"] == '1'){print 'selected';}?>>Новости</option>
                    <option value="2" <?php if ($rowarticle["theme"] == '2'){print 'selected';}?>>Музыкальные инструменты</option>
                    <option value="3" <?php if ($rowarticle["theme"] == '3'){print 'selected';}?>>Инструмены обработки звука</option>
                    <option value="4" <?php if ($rowarticle["theme"] == '4'){print 'selected';}?>>Нотная грамота</option>
                </select>
                <p>Текст</p>
                <textarea name="text" max="2000"><?php print htmlspecialchars($rowarticle["text"] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                <p>Выложить в общий доступ?</p>
                <select name="status">
                    <option value="0" <?php if ((int)$rowarticle["status"] == '0'){print 'selected';}?>>Нет</option>
                    <option value="1" <?php if ((int)$rowarticle["status"] == '1'){print 'selected';}?>>Да</option>
                </select>
                <br/>
                <p class="submit"><input class="button" name="create" type= "submit" value="Сохранить"></p>
                <p class="submit"><input class="button" name="delete" type= "submit" value="Удалить статью"></p>
            </form>
        </div>
        <?php if (!empty($_POST)) {
            $title = mysqli_real_escape_string($link, $_POST["title"] ?? '');
            $theme = (int)$_POST["theme"];
            $text = mysqli_real_escape_string($link, $_POST["text"] ?? '');
            $delete = isset($_POST["delete"]);
            $status = (int)$_POST["status"];
            $sqlcheck = 'SELECT * FROM article WHERE autor = "'. $UID. '" AND title = "'. $title. '"';
            $resultcheck = mysqli_query($link, $sqlcheck);
            $rowcheck = mysqli_fetch_assoc($resultcheck);
            if ($link == false){
                print 'Ошибка: Невозможно подключиться к MySQL ' . mysqli_connect_error();
            } elseif ($delete == true) {
                $sql = 'DELETE FROM `article` WHERE `idarticle` = "'. $idarticle. '" AND `autor` = "' . $UID . '"';
                $result = mysqli_query($link, $sql);
                if ($result == false) {
                    print 'Произошла ошибка при выполнении запроса';
                } else {
                    print("Статья успешно удалена!");
                }
            } elseif (isset($rowcheck["iduser"])){
                print 'У вас уже есть статья с идентичным названием';
            } elseif (empty ($title)|empty ($theme)){
                print 'Поля с названием и темой обязательны к заполнению';
            } elseif (mb_strlen($title) > 50) {
                print 'Название не должно содержать больше 50 символов';
            } elseif (mb_strlen($text) > 2000) {
                print 'Текст не должен содержать больше 2000 символов';
            } else{
                $sql = 'UPDATE `article` SET `title` = "'. $title. '", `theme` = "'. $theme.'", `text` = "'. $text. '", `status` = "'. $status. '" WHERE `idarticle` = "'. $idarticle. '" AND `autor` = "' . $UID . '"';
                $result = mysqli_query($link, $sql);
                if ($result == false) {
                    print 'Произошла ошибка при выполнении запроса';
                } else {
                    print("Статья успешно отредктирована!");
                }
            }
        }?>
        </div>
        <footer>
            <img src="img\yellow-flowing-music-notes-black-background-vector.jpg">
        </footer>
    </body>
</html>