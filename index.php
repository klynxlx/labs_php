<?php
// Змінні PHP
$x = "Привіт з PHP (X)";
$y = "Тут текст Y";

$texts = [
    "block2" => [
        "Блок 2 (сторінка 1). Це перший абзац тексту.",
        "Другий абзац у блоці 2 зі сторінки 1.",
        "Третій абзац для перевірки вигляду."
    ],
    "block3" => [
        "Блок 3. Сторінка 1 — тут інший текст.",
        "Додатковий абзац у блоці 3."
    ],
    "block4" => [
        "Блок 4. Текст для першої сторінки.",
        "Ще один абзац у блоці 4."
    ],
    "block5" => [
        "Блок 5. Основна інформація на сторінці 1.",
        "Тут буде карусель зі  слайдів."
    ],
    "block6" => [
        "Блок 6. Тут можна розмістити додаткові відомості.",
        "Сторінка 1 — підвал сайту."
    ]
];
// Меню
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
    <style>
        /* Спрощена версія Bootstrap-каруселі */
        .carousel {
            position: relative;
            width: 400px;
            height: 200px;
            margin-top: 20px;
            overflow: hidden;
            border: 2px solid #000;
            border-radius: 10px;
        }
        .carousel-inner {
            display: flex;
            transition: transform 0.5s ease;
            height: 100%;
        }
        .carousel-item {
            min-width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: bold;
            color: #000;
            font-size: 20px;
        }
        .carousel-control-prev,
        .carousel-control-next {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(0,0,0,0.5);
            color: white;
            border: none;
            font-size: 24px;
            width: 40px;
            height: 40px;
            cursor: pointer;
            border-radius: 50%;
        }
        .carousel-control-prev { left: 10px; }
        .carousel-control-next { right: 10px; }
    </style>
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
    <!-- Основний блок -->
    <div class="block block5">
        <h3>Створення Carousel</h3>

        <form id="carouselForm">
            <label>Кількість слайдів:</label>
            <input type="number" id="slideCount" min="1" max="10" value="3"><br><br>

            <label>Колір фону слайдів:</label>
            <input type="color" id="slideColor" value="#ffcc00"><br><br>

            <label>Текст для слайдів:</label>
            <input type="text" id="slideText" value="Слайд"><br><br>

            <button type="button" onclick="createCarousel()">Створити</button>
            <button type="button" onclick="saveCarousel()">Зберегти</button>
        </form>

        <div id="carouselPreview"></div>
    </div>
</div>

<script>
let carouselData = [];

function createCarousel() {
    const count = parseInt(document.getElementById('slideCount').value);
    const color = document.getElementById('slideColor').value;
    const text = document.getElementById('slideText').value;
    const container = document.getElementById('carouselPreview');
    container.innerHTML = ""; // очищення

    // дані для збереження
    carouselData = [];

    // створюємо структуру каруселі
    const carousel = document.createElement('div');
    carousel.className = 'carousel';
    carousel.id = 'carouselExample';

    const inner = document.createElement('div');
    inner.className = 'carousel-inner';

    for (let i = 0; i < count; i++) {
        const item = document.createElement('div');
        item.className = 'carousel-item';
        if (i === 0) item.classList.add('active');
        item.style.background = color;
        item.textContent = `${text} ${i + 1}`;
        inner.appendChild(item);

        carouselData.push({text: `${text} ${i + 1}`, color: color});
    }

    // кнопки управління
    const prev = document.createElement('button');
    prev.className = 'carousel-control-prev';
    prev.textContent = '‹';
    prev.onclick = () => moveSlide(-1);

    const next = document.createElement('button');
    next.className = 'carousel-control-next';
    next.textContent = '›';
    next.onclick = () => moveSlide(1);

    carousel.appendChild(inner);
    carousel.appendChild(prev);
    carousel.appendChild(next);
    container.appendChild(carousel);

    currentIndex = 0;
    updateCarousel();
}

// логіка перемикання
let currentIndex = 0;
function moveSlide(step) {
    const items = document.querySelectorAll('.carousel-item');
    currentIndex = (currentIndex + step + items.length) % items.length;
    updateCarousel();
}

function updateCarousel() {
    const inner = document.querySelector('.carousel-inner');
    inner.style.transform = `translateX(-${currentIndex * 100}%)`;
}

// збереження JSON
function saveCarousel() {
    fetch('save.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/json'},
        body: JSON.stringify(carouselData)
    })
    .then(r => r.json())
    .then(res => alert(res.message))
    .catch(err => console.error(err));
}
</script>

    <div class="block block6">
        <?php foreach($texts["block6"] as $p): ?>
            <p><?= $p ?></p>
        <?php endforeach; ?>
        <span class="white-box"><?= $y ?></span>
    </div>
</div>
</body>
</html>
