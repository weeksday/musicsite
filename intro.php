<?php require("includes/connection.php"); require("includes/bd.php");
$idarticle = $_GET["idarticle"];
$sqlarticle = 'SELECT * FROM `article` WHERE idarticle = '. $idarticle;
$resultarticle= mysqli_query($link, $sqlarticle);
$rowarticle = mysqli_fetch_assoc($resultarticle);
if ($rowarticle["status"] == 0){
    $url = ("/index.php");
    header('Location: '.$url);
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
        <div class="instr">
            <?php print '<h2>'. $rowarticle["title"]. '</h2>';
            print '<h3 class="autor">Автор статьи: <a href="user.php?ID='. $rowarticle["autor"].'">'. $rowarticle["autorname"]. '</h3></a>';
            print '<p>Текст: '. $rowarticle["text"]. '</p>';?>
        </div>
        <div class="knopki">
            <a href="userotziv.php?BOOKID=<?php print $idarticle; ?>">
                <button>
                    <p>Отзывы</p>
                </button>
            </a>
            <a href="writeotziv.php?BOOKID=<?php print $idarticle; ?>">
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