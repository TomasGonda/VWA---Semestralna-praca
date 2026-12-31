<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (
    !isset($_SESSION['admin_id']) ||
    !in_array($_SESSION['admin_role'] ?? '', ['admin', 'dev'], true)
) {
    header('Location: ../Pages/index.php');
    exit;
}

require_once __DIR__ . '/../../databaseConections/database.php';

$sql = "SELECT
            p.id_product,
            p.obrazok,
            p.cena,
            p.dostupnost,
            p.tag_1,
            p.tag_2,
            p.tag_3,

            pt_sk.nazov AS nazov_sk,
            pt_sk.popisok AS popisok_sk,
            pt_sk.parametre AS parametre_sk,

            pt_en.nazov AS nazov_en,
            pt_en.popisok AS popisok_en,
            pt_en.parametre AS parametre_en

        FROM products p

        LEFT JOIN product_translations pt_sk
            ON p.id_product = pt_sk.id_product
            AND pt_sk.language_id = (
                SELECT id FROM languages WHERE code = 'sk'
            )

        LEFT JOIN product_translations pt_en
            ON p.id_product = pt_en.id_product
            AND pt_en.language_id = (
                SELECT id FROM languages WHERE code = 'en'
            )

        ORDER BY p.dostupnost DESC";

$stmt = $pdo->query($sql);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC); ?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produkty | Administrácia LGR</title>

    <link rel="stylesheet" href="../../../shared/css/global.css">
    <link rel="stylesheet" href="../../../shared/css/Admin/adminInterface.css">

    <script>
        const BASE_URL = "../../../shared/";
    </script>
</head>

<body>
    <main>
        <div class="admin-messages">
            <h1>Správa Produktov</h1>
            <a href="../../Pages/index.php">Späť na hlavnú stránku</a>
            <div class="form-list">
                <article class="form-card">
                    <h2>Hľadať</h2>
                    <form id="product-search">
                        <input type="search" id="search-input" placeholder="Zadaj názov produktu...">
                        <button type="submit">Hľadať</button>
                    </form>
                    <p id="search-message" hidden></p>
                </article>
                <article class="form-card">
                    <h2>Vytvoriť nový produkt</h2>

                    <form class="admin-form create-translation" data-url="../../Admin/Admin-scripts/admin-scripts.php"
                        method="POST" enctype="multipart/form-data">

                        <input type="hidden" name="action" value="create-product">

                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                        <div class="product-forms">

                            <h3>Spoločné údaje produktu</h3>

                            <label>Cena (€):</label><br>
                            <input type="number" name="product_price_form" min="0" step="0.01" required><br>

                            <label>Obrázok:</label><br>

                            <div class="product-drop-zone" id="product-drop-zone">

                                <input type="file" name="product_img_form" id="product-img-input"
                                    accept="image/png, image/jpeg, image/webp" hidden required>

                                <div class="drop-content">
                                    <p>Presuň sem obrázok alebo klikni pre výber</p>
                                    <span>PNG, JPG, WEBP – maximálne 5 MB</span>
                                </div>

                                <img id="product-image-preview" hidden alt="Náhľad produktu">

                            </div><br>

                            <label>Dostupnosť:</label><br>
                            <select name="product_stored_form" required>
                                <option value="1">Dostupný</option>
                                <option value="0">Nedostupný</option>
                            </select><br>

                            <label>Tag 1:</label><br>
                            <?php
                            $selectedTag = null;
                            $tagNumber = 1;
                            require __DIR__ . '/../../phpComponents/product-tags.php'; ?><br>

                            <label>Tag 2:</label><br>
                            <?php $tagNumber = 2;
                            require __DIR__ . '/../../phpComponents/product-tags.php'; ?><br>

                            <label>Tag 3:</label><br>
                            <?php $tagNumber = 3;
                            require __DIR__ . '/../../phpComponents/product-tags.php'; ?><br>

                            <hr>

                            <h3>Slovenský preklad (SK)</h3>

                            <label>Názov:</label><br>
                            <input type="text" name="product_name_form_sk" required><br>

                            <label>Popisok:</label><br>
                            <textarea name="product_note_form_sk" rows="3" required></textarea><br>

                            <label>Parametre:</label><br>
                            <textarea name="product_parameters_form_sk" rows="10" required></textarea><br>

                            <hr>

                            <h3>Anglický preklad (EN)</h3>

                            <label>Name:</label><br>
                            <input type="text" name="product_name_form_en" required><br>

                            <label>Description:</label><br>
                            <textarea name="product_note_form_en" rows="3" required></textarea><br>

                            <label>Parameters:</label><br>
                            <textarea name="product_parameters_form_en" rows="10" required></textarea><br>

                            <button type="submit">Vytvoriť produkt</button>

                        </div>

                        <p class="form-message" hidden></p>

                    </form>
                </article>

                <?php foreach ($products as $product): ?>
                    <article class="form-card product-card" id="product-<?= (int) $product['id_product'] ?>">

                        <form class="admin-form edit-product" data-url="../Admin-scripts/admin-scripts.php" method="POST"
                            enctype="multipart/form-data">

                            <input type="hidden" name="action" value="update-product">

                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                            <input type="hidden" name="id_product" value="<?= (int) $product['id_product'] ?>">

                            <div class="product-forms">

                                <h2>Produkt #<?= (int) $product['id_product'] ?></h2>

                                <label>Názov (SK):</label>
                                <input type="text" name="product_name_form_sk"
                                    value="<?= htmlspecialchars($product['nazov_sk'] ?? '') ?>" required>

                                <label>Popis (SK):</label>
                                <textarea
                                    name="product_note_form_sk"><?= htmlspecialchars($product['popisok_sk'] ?? '') ?></textarea>

                                <label>Parametre (SK):</label>
                                <textarea name="product_parameters_form_sk"
                                    rows="10"><?= htmlspecialchars($product['parametre_sk'] ?? '') ?></textarea>

                                <label>Name (EN):</label>
                                <input type="text" name="product_name_form_en"
                                    value="<?= htmlspecialchars($product['nazov_en'] ?? '') ?>" required>

                                <label>Description (EN):</label>
                                <textarea name="product_note_form_en"
                                    rows="3"><?= htmlspecialchars($product['popisok_en'] ?? '') ?></textarea>

                                <label>Parameters (EN):</label>
                                <textarea name="product_parameters_form_en"
                                    rows="10"><?= htmlspecialchars($product['parametre_en'] ?? '') ?></textarea>

                                <label>Obrázok (nepovinné):</label>

                                <input type="file" name="product_img_form" accept="image/png, image/jpeg, image/webp">

                                <img src="../../../shared/imgs/<?= htmlspecialchars($product['obrazok'] ?? '') ?>"
                                    alt="Náhľad produktu" class="product-image-preview">

                                <label>Cena (€):</label>
                                <input type="number" name="cena" step="0.01" min="0"
                                    value="<?= htmlspecialchars((string) $product['cena']) ?>" required>

                                <label>Dostupnosť:</label>
                                <select name="dostupnost">
                                    <option value="1" <?= (bool) $product['dostupnost'] ? 'selected' : '' ?>>
                                        Dostupný
                                    </option>
                                    <option value="0" <?= !(bool) $product['dostupnost'] ? 'selected' : '' ?>>
                                        Nedostupný
                                    </option>
                                </select><br>
                                <label>Tag 1:</label><br>
                                <?php
                                $tagNumber = 1;
                                $selectedTag = $product['tag_1'];
                                require __DIR__ . '/../../phpComponents/product-tags.php';
                                ?><br>

                                <label>Tag 2:</label><br>
                                <?php
                                $tagNumber = 2;
                                $selectedTag = $product['tag_2'];
                                require __DIR__ . '/../../phpComponents/product-tags.php';
                                ?><br>

                                <label>Tag 3:</label><br>
                                <?php
                                $tagNumber = 3;
                                $selectedTag = $product['tag_3'];
                                require __DIR__ . '/../../phpComponents/product-tags.php';
                                ?><br>

                                <button type="submit">Uložiť zmeny</button>
                                <button type="submit" class="delete-button">
                                    Vymazať produkt
                                </button>

                            </div>

                            <p class="form-message" hidden></p>
                        </form>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </main>
    <script src="../../../shared/js/Admin-js/admin-scripts.js"></script>
</body>