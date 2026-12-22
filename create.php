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
            <h2>Создание новой статьи</h2>
            <form method="post">
                <p>Название статьи</p>
                <input type="text" name="title">
                <p>Тема</p>
                <select name="theme">
                    <option value="0">Выберите вариант ответа</option>
                    <option value="1">Новости</option>
                    <option value="2">Музыкальные инструменты</option>
                    <option value="3">Инструмены обработки звука</option>
                    <option value="4">Нотная грамота</option>
                </select>
                <p>Текст</p>
                <textarea name="text" max="2000"></textarea>
                <p>Выложить в общий доступ?</p>
                <select name="status">
                    <option value="0">Нет</option>
                    <option value="1">Да</option>
                </select>
                <br/>
                <p class="submit"><input class="button" name="create" type= "submit" value="Создать"></p>
            </form>
        </div>
        <?php
        if (!empty($_POST)) {
            $title = $_POST["title"];
            $theme = (int)$_POST["theme"];
            $text = $_POST["text"];
            $status = (int)$_POST["status"];
            $title = mysqli_real_escape_string($link, $title);
            $text = mysqli_real_escape_string($link, $text);
            $sqlcheck = 'SELECT * FROM article WHERE autor = "'. $UID. '" AND title = "'. $title. '"';
            $resultcheck = mysqli_query($link, $sqlcheck);
            $rowcheck = mysqli_fetch_assoc($resultcheck);
            $autorName = mysqli_real_escape_string($link, $_SESSION["name"] ?? "");
            if ($link == false){
                print 'Ошибка: Невозможно подключиться к MySQL ' . mysqli_connect_error();
            } elseif (isset($rowcheck["iduser"])){
                print 'У вас уже есть статья с идентичным названием';
            } elseif (empty ($title)|empty ($theme)){
                print 'Поля с названием и темой обязательны к заполнению';
            } elseif (mb_strlen($title) > 50) {
                print 'Название не должно содержать больше 50 символов';
            } elseif (mb_strlen($text) > 2000) {
                print 'Текст не должен содержать больше 2000 символов';
            } else{
                $sql = 'INSERT INTO `article`(`autor`, `autorname`, `title`, `theme`, `text`, `status`) VALUES ("'. $UID. '", "'. $autorName. '", "'. $title. '", "'. $theme. '", "'. $text. '", "'. $status. '")';
                $sql1 = 'UPDATE `users` SET `articlesnum` = `articlesnum` + 1 WHERE iduser = "'. $UID. '"';
                $result = mysqli_query($link, $sql);
                $result1 = mysqli_query($link, $sql1);
                if ($result == false || $result1 == false) {
                    print 'Произошла ошибка при выполнении запроса';
                } else {
                    print("Статья успешно создана!");
                    $_SESSION["books"] = 1;
                }
            }
        } 
        ?>
        <footer>
            <img src="img\yellow-flowing-music-notes-black-background-vector.jpg">
        </footer>
    </body>
</html>