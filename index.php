<?php
$title = "Баранов Вячеслав Иванович, 241-362, Лабораторная работа №3";
$currentPage = "index";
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
    <h1>Персональный сайт о языке PHP</h1>
    <nav>
        <a href="<?php echo 'index.php'; ?>"<?php if($currentPage=="index") echo ' class="selected_menu"'; echo '>Главная'; ?></a>
        <a href="<?php echo 'about.php'; ?>"<?php if($currentPage=="about") echo ' class="selected_menu"'; echo '>О PHP'; ?></a>
        <a href="<?php echo 'contacts.php'; ?>"<?php if($currentPage=="contacts") echo ' class="selected_menu"'; echo '>Ссылки'; ?></a>
    </nav>
</header>

<main>
    <h2>Что такое PHP?</h2>
    <p><b>PHP</b> — это язык сценариев, работающий на стороне сервера, который был создан специально для разработки веб-приложений. 
    Его основная задача — динамическое формирование HTML-кода страниц и взаимодействие с базами данных. 
    Сегодня PHP является одной из ключевых технологий веб-разработки и широко используется в создании сайтов любой сложности: 
    от простых визиток до крупных систем управления контентом.</p>

    <p>Преимущество PHP заключается в простоте изучения, огромном сообществе и большом количестве готовых решений. 
    Благодаря PHP работают такие популярные CMS, как <b>WordPress, Joomla, Drupal</b>, а также множество крупных проектов, включая социальные сети и интернет-магазины.</p>

    <h2>Почему PHP до сих пор популярен?</h2>
    <ul>
        <?php
        $reasons = [
            "Легко изучать даже новичкам",
            "Поддерживается на большинстве хостингов",
            "Имеет обширную стандартную библиотеку функций",
            "Интегрируется с большинством СУБД (MySQL, PostgreSQL, SQLite)",
            "Используется в известных CMS и фреймворках"
        ];
        foreach($reasons as $reason) {
            echo "<li>$reason</li>";
        }
        ?>
    </ul>

    <h2>Иллюстрация</h2>
    <?php
    echo '<img src="fotos/foto'.(date('s')%2+1).'.jpg" width="300" alt="PHP логотип">';
    ?>
</main>

<footer>
    <?php echo "Сформировано ".date("d.m.Y в H:i:s"); ?>
</footer>
</body>
</html>
