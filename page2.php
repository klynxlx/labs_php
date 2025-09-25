<?php
// Змінні PHP для цієї сторінки
$x = "Вітаємо на сторінці 2";
$y = "Тут показано змінну Y зі сторінки 2";

// Масив текстів з кількома абзацами
$texts = [
    "block2" => [
        "Блок 2 (сторінка 2). Це перший абзац тексту.",
        "Другий абзац у блоці 2 зі сторінки 2.",
        "Третій абзац для перевірки вигляду."
    ],
    "block3" => [
        "Блок 3. Сторінка 2 — тут інший текст.",
        "Додатковий абзац у блоці 3."
    ],
    "block4" => [
        "Блок 4. Текст для другої сторінки.",
        "Ще один абзац у блоці 4."
    ],
    "block5" => [
        "Блок 5. Основна інформація на сторінці 2.",
        "Другий абзац для блоку 5."
    ],
    "block6" => [
        "Блок 6. Тут можна розмістити додаткові відомості.",
        "Сторінка 2 — підвал сайту."
    ]
];

// Меню (однакове для всіх сторінок)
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
    <title>Сторінка 2</title>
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
    <div class="block block2">
        <?php foreach($texts["block2"] as $p): ?>
            <p><?= $p ?></p>
        <?php endforeach; ?>
    </div>

    <div class="block block3">
        <?php foreach($texts["block3"] as $p): ?>
            <p><?= $p ?></p>
        <?php endforeach; ?>
    </div>

    <div class="block block4">
        <?php foreach($texts["block4"] as $p): ?>
            <p><?= $p ?></p>
        <?php endforeach; ?>
    </div>

    <div class="block block5">
        <?php foreach($texts["block5"] as $p): ?>
            <p><?= $p ?></p>
        <?php endforeach; ?>

        <p><img src="photo_2024-09-20_15-13-27.jpg" alt="Малюнок" width="150"></p>
        <p><a href="https://www.wikipedia.org">Перейти на Wikipedia</a></p>
    </div>

    <div class="block block6">
        <?php foreach($texts["block6"] as $p): ?>
            <p><?= $p ?></p>
        <?php endforeach; ?>
        <span class="white-box"><?= $y ?></span>
    </div>
</div>
</body>
</html>
