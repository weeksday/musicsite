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
    <h2>Статьи</h2>
    <form method="get" class="filter">
        <select name="filter">
            <option value="0">Фильтр</option>
            <option value="1">Новости</option>
            <option value="2">Музыкальные инструменты</option>
            <option value="3">Инструмены обработки звука</option>
            <option value="4">Нотная грамота</option>
        </select>
        <input type="submit" value="Выбрать">
    </form>
    <ul class="menu-main">
    <?php
    $filter = (int)($_GET["filter"] ?? 0);
    if (empty($filter)) {
        $sql1 = 'SELECT * FROM `article` WHERE `status` = 1';
    } else {

        $sql1 = 'SELECT * FROM `article` WHERE `status` = 1 AND `theme` ='. $filter;
    }
    $result1 = mysqli_query($link, $sql1);
    if ($result1 == false) {
        print("Произошла ошибка при выполнении запроса");
    }
    else {
        while($row1 = mysqli_fetch_assoc($result1)) {
            if ($row1["theme"] == '1') {
                $arttheme = 'Новости';
            } elseif ($row1["theme"] == '2') {
                $arttheme = 'Музыкальные инструменты';
            } elseif ($row1["theme"] == '3') {
                $arttheme = 'Инструмены обработки звука';
            } elseif ($row1["theme"] == '4') {
                $arttheme = 'Нотная грамота';
            }
            if ($row1["special"] == '1') {
                print '<li>
                    <a href="theory.php" class="choise">
                        <div class="choise">
                            <h4>Название</h4>
                            <h5>Краткие основы музыкальной теории</h5>
                            <h4>Тема</h4>
                            <h5>Нотная грамота</h5>
                            <h4>Автор</h4>
                            <h5>Парамонов Владислав</h5>
                        </div>  
                    </a>
                </li>';
            } elseif ($row1["special"] == '2') {
                print '<li>
                    <a href="piano.php" class="choise">
                        <div class="choise">
                            <h4>Название</h4>
                            <h5>Игра на фортепиано</h5>
                            <h4>Тема</h4>
                            <h5>Музыкальные инструменты</h5>
                            <h4>Автор</h4>
                            <h5>Парамонов Владислав</h5>
                        </div>  
                    </a>
                </li>';
            } elseif ($row1["special"] == '3') {
                print '<li>
                    <a href="soundredact.php" class="choise">
                        <div class="choise">
                            <h4>Название</h4>
                            <h5>Инструменты редактирования музыки</h5>
                            <h4>Тема</h4>
                            <h5>Инструмены обработки звука</h5>
                            <h4>Автор</h4>
                            <h5>Парамонов Владислав</h5>
                        </div>  
                    </a>
                </li>';
            } else {
                print '<li>
                    <a href="intro.php?idarticle='; print $row1["idarticle"]; print '" class="choise">
                        <div class="choise">
                            <h4>Название</h4>
                            <h5>'. $row1["title"]. '</h5>
                            <h4>Тема</h4>
                            <h5>'. $arttheme. '</h5>
                            <h4>Автор</h4>
                            <h5>'. $row1["autorname"] .'</h5>
                        </div>
                    </a>
                </li>';
            }
        }
    }
    ?>
    </ul>
    <footer>
        <img src="img\yellow-flowing-music-notes-black-background-vector.jpg">
    </footer>
    </body>
</html>