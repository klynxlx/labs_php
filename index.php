<?php
// Змінні PHP
$x = "Привіт з PHP (X)";
$y = "Тут текст Y";

$texts = [
    "block2" => "Це блок 2. Тут може бути додатковий текст або список.",
    "block3" => "Це блок 3. Довільний абзац тексту з PHP.",
    "block4" => "Це блок 4. Ще один абзац.",
    "block5" => "Це блок 5. Основна частина контенту сторінки.",
    "block6" => "Це блок 6. Тут можна вставити щось підвалоподібне."
];

// Меню в масиві
$menu = [
    "index.php" => "Головна",
    "page2.php" => "Сторінка 2",
    "page3.php" => "Сторінка 3",
    "page4.php" => "Сторінка 4",
    "page5.php" => "Сторінка 5",
];
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Мій сайт</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <!-- X -->
    <div class="block x"><span class="white-box"><?= $x ?></span></div>

    <!-- Блок 1 = меню -->
    <div class="block block1">
        <h3>Меню</h3>
        <ul>
            <?php foreach($menu as $link => $title): ?>
                <li><a href="<?= $link ?>"><?= $title ?></a></li>
            <?php endforeach; ?>
        </ul>
    </div>

    <!-- Інші блоки -->
    <div class="block block2"><?= $texts["block2"] ?>
        <ol>
            <li>Перший</li>
            <li>Другий</li>
            <li>Третій</li>
        </ol>
    </div>
    <div class="block block3"><?= $texts["block3"] ?></div>
    <div class="block block4"><?= $texts["block4"] ?></div>
    <div class="block block5">
        <?= $texts["block5"] ?>
        <p><img src="photo_2024-09-20_15-13-27.jpg" alt="Малюнок" width="150"></p>
        <p><a href="https://www.google.com">Перейти на Google</a></p>
        <img src="photo_2024-09-20_15-13-27.jpg" width="200" usemap="#mymap">
        <map name="mymap">
            <area shape="rect" coords="0,0,100,100" href="https://www.google.com" alt="Google">
            <area shape="rect" coords="100,0,200,100" href="https://www.wikipedia.org" alt="Wiki">
        </map>
    </div>
   <div class="block block6">
    <span><?= $texts["block6"] ?></span>
    <span class="white-box"><?= $y ?></span>
</div>
</div>
</body>
</html>
