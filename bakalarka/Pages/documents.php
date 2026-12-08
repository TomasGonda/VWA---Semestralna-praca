<?php
require_once __DIR__ . '/../databaseConections/database_ini.php';

?>

<head>
    <title>Dokumenty</title>
    <?php require_once __DIR__ . '/../phpComponents/header.php'; ?> 
</head>

<body>
    <?php require_once __DIR__ . '/../phpComponents/top-section.php'; ?>
    <main>
        <div class="main-columns">

            <div class="main-left">
                <h2><?=htmlspecialchars($translations['personal_info'] ?? "Osobné údaje")?></h2>
                <p><?=htmlspecialchars($translations['personal_info_label'] ?? "Informácie o uchovávaní osobných údajov")?></p>
                <a class="personal-pdf"><?=htmlspecialchars($translations['personal_info'] ?? "Stiahnuť PDF")?></a>
            </div>

            <div class="main-right">
                <?php require_once __DIR__ . '/../phpComponents/side-menu.php'; ?>
            </div>

        </div>

    </main>

</body>