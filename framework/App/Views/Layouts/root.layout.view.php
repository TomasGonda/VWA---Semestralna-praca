<?php

/** @var string $contentHTML */
/** @var \Framework\Auth\AppUser $user */
/** @var \Framework\Support\LinkGenerator $link */
?>
<!DOCTYPE html>
<html lang="sk">

<head>
    <title><?= App\Configuration::APP_NAME ?></title>
    <!-- Favicons -->
    <link rel="apple-touch-icon" sizes="180x180" href="<?= $link->asset('favicons/apple-touch-icon.png') ?>">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= $link->asset('favicons/favicon-32x32.png') ?>">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= $link->asset('favicons/favicon-16x16.png') ?>">
    <link rel="manifest" href="<?= $link->asset('favicons/site.webmanifest') ?>">
    <link rel="shortcut icon" href="<?= $link->asset('favicons/favicon.ico') ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL"
        crossorigin="anonymous"></script>

    <script>
        const BASE_URL = <?= json_encode($link->asset('')) ?>;
    </script>
    <script src="<?= $link->asset('js/client-scripts.js') ?>" defer></script>

    <link rel="stylesheet" href="<?= $link->asset('css/global.css') ?>">
    <link rel="stylesheet" href="<?= $link->asset('css/top-section.css') ?>">
    <link rel="stylesheet" href="<?= $link->asset('css/top-responsivity.css') ?>">
    <link rel="stylesheet" href="<?= $link->asset('css/main-section.css') ?>">
    <link rel="stylesheet" href="<?= $link->asset('css/main-responsivity.css') ?>">
    <link rel="stylesheet" href="<?= $link->asset('css/Admin/adminInterface.css') ?>">
    <link rel="stylesheet" href="<?= $link->asset('css/Admin/adminLogin.css') ?>">
</head>
<?php if ($user->isLoggedIn()): ?>
    <?php $role = $user->getRole(); ?>

    <section class="admin-panel">
        <?php if ($role === 'dev'): ?>
            <h2>Developer</h2>
        <?php else: ?>
            <h2>Administrátor</h2>
        <?php endif; ?>

        <div class="admin-controls">
            <a href="<?= $link->url("admin.adminProduct") ?>">Správa produktov</a>
            <a href="<?= $link->url("admin.adminFiles") ?>">Správa súborov</a>
            <a href="<?= $link->url("admin.adminFormular") ?>">Správy z formulára</a>
            <a href="<?= $link->url("admin.adminTranslations") ?>">Správa prekladov</a>

            <?php if ($role === 'dev'): ?>
                <a href="../Dev-tools/devPanel.php">Developer sekcia</a>
            <?php endif; ?>

            <a href="<?= $link->url("auth.logout") ?>">Odhlásiť sa</a>
        </div>
    </section>
<?php endif; ?>

<body>
    <div class="top-section">
        <div class="top-menu">
            <div class="top-menu-inner">
                <span><?= htmlspecialchars($translations['title'] ?? "Športové výsledkové tabule", ENT_QUOTES, "UTF-8") ?></span>

                <nav class="top-links">
                    <a href="<?= $link->url("auth.login") ?>">
                        <?= htmlspecialchars($translations['about'] ?? "O Nás", ENT_QUOTES, "UTF-8") ?>
                    </a>

                    <a href="<?= $link->url("home.contact") ?>">
                        <?= htmlspecialchars($translations['contact'] ?? "Kontakt", ENT_QUOTES, "UTF-8") ?>
                    </a>
                    <div class="language-switch">
                        <button class="language-button" type="button" aria-expanded="false">
                            <?php if (($currentLanguage ?? 'sk') === 'sk'): ?>
                                <img src="<?= $link->asset('imgs/Flag_of_Slovakia.png') ?>" alt="">
                                <span>SK</span>
                            <?php elseif (($currentLanguage ?? 'sk') === 'en'): ?>
                                <img src="<?= $link->asset('imgs/england.png') ?>" alt="">
                                <span>EN</span>
                            <?php endif; ?>
                            <span class="arrow">▼</span>
                        </button>

                        <div class="language-dropdown">
                            <a href="?lang=sk">
                                <img src="<?= $link->asset('imgs/Flag_of_Slovakia.png') ?>" alt="">
                                Slovenčina
                            </a>

                            <a href="?lang=en">
                                <img src="<?= $link->asset('imgs/england.png') ?>" alt=""> English
                            </a>
                        </div>
                    </div>
                </nav>
            </div>
        </div>

        <header class="top-header">
            <a href="<?= $link->url('home.index') ?>" class="logo-link">
                <img class="header-img" src="<?= $link->asset('imgs/Logo_cele.png') ?>" alt="LGR - domovská stránka">
            </a>

            <form class="search-form" action="" method="get">
                <input type="search" name="q" placeholder=<?= htmlspecialchars($translations['search_placeholder'] ?? "Vyhľadávanie", ENT_QUOTES, "UTF-8") ?> aria-label="Vyhľadávanie produktov">

                <button type="submit" aria-label="Hľadať">
                    <?= htmlspecialchars($translations['search'] ?? "Hľadať", ENT_QUOTES, "UTF-8") ?></button>
            </form>

            <div class="header-actions">
                <a href=""><?= htmlspecialchars($translations['cart'] ?? "Košík", ENT_QUOTES, "UTF-8") ?></a>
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

                <a
                    href=""><?= htmlspecialchars($translations['menu_sport_tables'] ?? "Športové tabule", ENT_QUOTES, "UTF-8") ?></a>
                <a
                    href=""><?= htmlspecialchars($translations['menu_stop_watch'] ?? "Stopky", ENT_QUOTES, "UTF-8") ?></a>
                <a
                    href=""><?= htmlspecialchars($translations['menu_basketball'] ?? "Basketball", ENT_QUOTES, "UTF-8") ?></a>
                <a
                    href=""><?= htmlspecialchars($translations['menu_utilities'] ?? "Príslušenstvo", ENT_QUOTES, "UTF-8") ?></a>
            </nav>
        </div>
    </div>

    <main>
        <?= $contentHTML ?>
    </main>

    <footer>
        //footer
    </footer>
</body>

</html>