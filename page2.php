<?php
// Змінні PHP для сторінки
$x = "Вітаємо на сторінці 2";
$y = "Тут показано змінну Y зі сторінки 2";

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
        "Тут буде карусель зі збережених слайдів."
    ],
    "block6" => [
        "Блок 6. Тут можна розмістити додаткові відомості.",
        "Сторінка 2 — підвал сайту."
    ]
];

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

    <!-- Меню -->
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

    <!-- Центральний блок з каруселлю -->
    <div class="block block5">
        <h3>Карусель із сервера (без фреймворків)</h3>
        <div id="carouselContainer"></div>

        <script>
        async function loadCarousel() {
            const res = await fetch('load.php');
            const data = await res.json();
            const container = document.getElementById('carouselContainer');
            container.innerHTML = "";

            if (!data || data.length === 0) {
                container.innerHTML = "<p>Немає збережених слайдів.</p>";
                return;
            }

            // Створюємо структуру каруселі
            const carousel = document.createElement('div');
            carousel.className = 'carousel';
            const slides = [];

            data.forEach((slideData, i) => {
                const slide = document.createElement('div');
                slide.className = 'slide';
                slide.style.background = slideData.color;
                slide.textContent = slideData.text;
                if (i === 0) slide.classList.add('active');
                carousel.appendChild(slide);
                slides.push(slide);
            });

            container.appendChild(carousel);

            // Автоматична зміна слайдів
            let current = 0;
            setInterval(() => {
                slides[current].classList.remove('active');
                current = (current + 1) % slides.length;
                slides[current].classList.add('active');
            }, 3000);
        }

        loadCarousel();
        setInterval(loadCarousel, 10000); // оновлення даних з сервера раз на 10 секунд
        </script>

        <style>
        .carousel {
            position: relative;
            width: 400px;
            height: 200px;
            overflow: hidden;
            border: 2px solid #000;
            margin: 10px 0;
        }
        .slide {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0; left: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: bold;
            font-size: 1.2em;
            color: white;
            opacity: 0;
            transition: opacity 0.5s ease-in-out;
        }
        .slide.active {
            opacity: 1;
        }
        </style>
    </div>

    <!-- Блок 6 -->
    <div class="block block6">
        <?php foreach($texts["block6"] as $p): ?>
            <p><?= $p ?></p>
        <?php endforeach; ?>
        <span class="white-box"><?= $y ?></span>
    </div>

</div>
</body>
</html>
