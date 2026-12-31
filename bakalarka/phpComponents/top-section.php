<?php
//var_dump($language);
//var_dump($translations);


//echo '<pre>';
//var_dump($_SESSION['admin_id']);
//var_dump($_SESSION['admin_role']);
//echo '</pre>'; 
?>

<?php if (isset($_SESSION['admin_id'])): ?>
    <section class="admin-panel">
        <?php if (($_SESSION['admin_role'] ?? '') === 'dev'): ?>
            <h2>Developer</h2>
        <?php else: ?>
            <h2>Administrátor</h2>
        <?php endif ?>
        <p id="contact-message" class="form-message" hidden></p>

        <div class="admin-controls">
            <a href="../Admin/Pages/adminProducts.php">Správa produktov</a>
            <a href="../Admin/Pages/admin-files.php">Správa súborov</a>
            <a href="../Admin/Pages/adminFormular.php">Správy z formulára</a>
            <a href="../Admin/Pages/admin-translations.php">Správa prekladov</a>
            <?php if (($_SESSION['admin_role'] ?? '') === 'dev'): ?>
                <a href="../Dev-tools/devPanel.php">Developer sekcia</a>
            <?php endif; ?>
            <form method="POST" action="../Admin/Admin-scripts/admin-scripts.php">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                <input type="hidden" name="action" value="logout">
                <button class="logout" type="submit">Odhlásiť sa</button>
            </form>
        </div>
    </section>

<?php endif; ?>
<link rel="stylesheet" href="../../shared/css/top-section.css">
<link rel="stylesheet" href="../../shared/css/top-responsivity.css">
<link rel="stylesheet" href="../../shared/css/Admin/adminInterface.css">

<div class="top-section">
    <div class="top-menu">
        <div class="top-menu-inner">
            <span>
                <?= htmlspecialchars($translations['title'] ?? 'Športové výsledkové tabule') ?>
            </span>

            <nav class="top-links">
                <a href="../Pages/aboutUs.php">
                    <?= htmlspecialchars($translations['about'] ?? 'O nás') ?>
                </a>

                <a href="../Pages/contact.php">
                    <?= htmlspecialchars($translations['contact'] ?? 'Kontakt') ?>
                </a>
                <div class="language-switch">
                    <button class="language-button" type="button" aria-expanded="false">
                        <?php if ($language === 'sk'): ?>
                            <img src="../../shared/imgs/Flag_of_Slovakia.png" alt="">
                            <span>SK</span>
                        <?php else: ?>
                            <img src="../../shared/imgs/england.png" alt="">
                            <span>EN</span>
                        <?php endif; ?>

                        <span class="arrow">▼</span>
                    </button>

                    <div class="language-dropdown">
                        <a href="?lang=sk">
                            <img src="../../shared/imgs/Flag_of_Slovakia.png" alt="">
                            <?= htmlspecialchars($translations['slovak_language'] ?? 'Slovenčina') ?>
                        </a>

                        <a href="?lang=en">
                            <img src="../../shared/imgs/england.png" alt="">
                            <?= htmlspecialchars($translations['english_language'] ?? 'English') ?>
                        </a>
                    </div>
                </div>
            </nav>
        </div>
    </div>

    <header class="top-header">
        <a href="../Pages/index.php" class="logo-link">
            <img class="header-img" src="../../shared/imgs/Logo_cele.png" alt="LGR - domovská stránka">
        </a>

        <!--<form class="search-form" action="" method="get">
            <input type="search" name="q"
                placeholder="<?= htmlspecialchars($translations['search_placeholder'] ?? 'Vyhľadávanie') ?>"
                aria-label="Vyhľadávanie produktov">

            <button type="submit" aria-label="Hľadať">
                <?= htmlspecialchars($translations['search'] ?? 'Hľadať') ?>
            </button>
        </form> -->

        <div class="header-actions">
            <a href="">
                <?= htmlspecialchars($translations['cart'] ?? 'Košík') ?>
            </a>
        </div>
    </header>

    <div class="main-menu">

        <button class="hamburger" id="hamburger" type="button" aria-label="Otvoriť navigáciu" aria-expanded="false"
            aria-controls="nav-bar">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <nav class="nav-bar" id="nav-bar" aria-label="Hlavná navigácia">

            <a href="">
                <?= htmlspecialchars($translations['general_info'] ?? 'Všeobecné informácie') ?>
            </a>

            <a href="../Pages/productGallery.php">
                <?= htmlspecialchars($translations['menu_sport_tables'] ?? 'Športové tabule') ?>
            </a>

            <a href="../Pages/utilities.php">
                <?= htmlspecialchars($translations['menu_utilities'] ?? 'Basketball') ?>
            </a>

            <a href="../Pages/documents.php">
                <?= htmlspecialchars($translations['documents'] ?? 'Dokumenty') ?>
            </a>

        </nav>
    </div>
</div>