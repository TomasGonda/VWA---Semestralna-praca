<?php
require_once __DIR__ . '/../databaseConections/database_ini.php';

?>

<head>
    <title>Hlavná stránka</title>
    <?php require_once __DIR__ . '/../phpComponents/header.php'; ?>   
</head>

<body>
    <?php require_once __DIR__ . '/../phpComponents/top-section.php'; ?>
    <main>
        <div class="main-columns-home">
            <div class="main-left-home">
                <div class="carousel-img">
                    <img id="carousel-img" src="../../shared/imgs/o2arena1-700x400.jpg" alt="Hokejbal">

                    <button class="carousel-arrow prev" id="prev-image" type="button"
                        aria-label="Predchádzajúci obrázok">&#10094;</button>

                    <button class="carousel-arrow next" id="next-image" type="button"
                        aria-label="Nasledujúci obrázok">&#10095;</button>
                </div>
            </div>

            <div class="main-right-home">
                <?php require_once __DIR__ . '/../phpComponents/side-menu.php'; ?>
            </div>

        </div>

    </main>

</body>