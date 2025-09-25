<?php
$title = "Баранов Вячеслав Иванович, 241-362, Лабораторная работа №3";
$currentPage = "about";
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?php echo $title; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>Подробнее о PHP</h1>
    <nav>
        <a href="<?php echo 'index.php'; ?>"<?php if($currentPage=="index") echo ' class="selected_menu"'; echo '>Главная'; ?></a>
        <a href="<?php echo 'about.php'; ?>"<?php if($currentPage=="about") echo ' class="selected_menu"'; echo '>О PHP'; ?></a>
        <a href="<?php echo 'contacts.php'; ?>"<?php if($currentPage=="contacts") echo ' class="selected_menu"'; echo '>Ссылки'; ?></a>
    </nav>
</header>

<main>
    <h2>История языка</h2>
    <p>PHP появился в 1994 году благодаря датскому программисту Расмусу Лердорфу. Изначально это был набор CGI-скриптов для учета посещаемости его личного сайта. 
    Со временем язык развивался, становился мощнее и популярнее. Сейчас PHP поддерживается крупнейшими IT-компаниями и используется миллионами разработчиков по всему миру.</p>

    <h2>Возможности PHP</h2>
    <p>PHP — это не только генерация HTML-кода. Он позволяет:</p>
    <ul>
        <?php
        $features = [
            "Работа с базами данных (MySQL, PostgreSQL и др.)",
            "Обработка форм и файлов",
            "Создание и управление сессиями и cookie",
            "Работа с графикой через GD-библиотеку",
            "Интеграция с внешними API",
            "Создание REST и SOAP веб-сервисов"
        ];
        foreach($features as $feature) {
            echo "<li>$feature</li>";
        }
        ?>
    </ul>

    <h2>Пример PHP-кода</h2>
    <p>Ниже приведён простой пример PHP-скрипта, который выводит текущее время:</p>
    <pre>
    &lt;?php
        echo "Текущее время: ".date("H:i:s");
    ?&gt;
    </pre>
</main>

<footer>
    <?php echo "Сформировано ".date("d.m.Y в H:i:s"); ?>
</footer>
</body>
</html>
