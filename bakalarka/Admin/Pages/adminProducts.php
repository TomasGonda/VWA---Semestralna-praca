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

$sql = "select id_product, id_translation, nazov, popisok, obrazok, cena, dostupnost from products order by nazov desc";

$stmt = $pdo->query($sql);
$products = $stmt->fetchAll(); ?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produkty | Administrácia LGR</title>

    <link rel="stylesheet" href="../../../shared/css/global.css">
    <link rel="stylesheet" href="../../../shared/css/Admin/adminInterface.css">
    <link rel="stylesheet" href="../../../shared/css/Admin/adminTranslations.css">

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
                    <h2>Vytvoriť nový produkt</h2>

                    <form class="admin-form create-translation" data-url="../../Admin/Admin-scripts/admin-scripts.php"
                        method="POST" enctype="multipart/form-data">

                        <input type="hidden" name="action" value="create-product">

                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                        <div class="translation-forms">

                            <h3>Spoločné údaje produktu</h3>

                            <label>Cena (€):</label>
                            <input type="number" name="product_price_form" min="0" step="0.01" required>

                            <label>Obrázok:</label>

                            <div class="product-drop-zone" id="product-drop-zone">

                                <input type="file" name="product_img_form" id="product-img-input"
                                    accept="image/png, image/jpeg, image/webp" hidden required>

                                <div class="drop-content">
                                    <p>Presuň sem obrázok alebo klikni pre výber</p>
                                    <span>PNG, JPG, WEBP – maximálne 5 MB</span>
                                </div>

                                <img id="product-image-preview" hidden alt="Náhľad produktu">

                            </div>

                            <label>Dostupnosť:</label><br>
                            <select name="product_stored_form" required>
                                <option value="1">Dostupný</option>
                                <option value="0">Nedostupný</option>
                            </select><br>

                            <hr>

                            <h3>Slovenský preklad (SK)</h3>

                            <label>Názov:</label>
                            <input type="text" name="product_name_form_sk" required>

                            <label>Popisok:</label><br>
                            <textarea name="product_note_form_sk" required></textarea>

                            <hr>

                            <h3>Anglický preklad (EN)</h3>

                            <label>Name:</label>
                            <input type="text" name="product_name_form_en" required><br>

                            <label>Description:</label><br>
                            <textarea name="product_note_form_en" required></textarea><br>

                            <button type="submit">Vytvoriť produkt</button>

                        </div>

                        <p class="form-message" hidden></p>

                    </form>
                </article>

                <article class="form-card">
                    <h2>Hľadať</h2>
                    <form id="product-search">
                        <input type="search" id="search-input" placeholder="Zadaj tag prekladu...">
                        <button type="submit">Hľadať</button>
                    </form>
                    <p id="search-message" hidden></p>
                </article>

                <?php foreach ($products as $product): ?>
                    <article class="form-card product-card" id="product-<?= (int) $product['id_product'] ?>">

                        <form class="admin-form edit-product" data-url="../Admin-scripts/updateProduct.php" method="POST">

                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                            <input type="hidden" name="id_product" value="<?= (int) $product['id_product'] ?>">

                            <input type="hidden" name="id_translation" value="<?= (int) $product['id_translation'] ?>">

                            <div class="product-forms">

                                <h2>
                                    Produkt #<?= (int) $product['id_product'] ?>
                                </h2>

                                <label>Názov:</label>
                                <input type="text" name="nazov" value="<?= htmlspecialchars($product['nazov']) ?>" required>

                                <label>Popis:</label>
                                <textarea name="popisok"><?= htmlspecialchars($product['popisok'] ?? '') ?></textarea>

                                <label>Obrázok:</label>
                                <input type="text" name="obrazok"
                                    value="<?= htmlspecialchars($product['obrazok'] ?? '') ?>">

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
                                </select>

                                <button type="submit">Uložiť zmeny</button>

                            </div>

                            <p class="form-message" hidden></p>
                        </form>

                        <?php if (($_SESSION['admin_role'] ?? '') === 'dev'): ?>
                            <form class="admin-form delete-product" data-url="../Admin-scripts/deleteProduct.php" method="POST"
                                onsubmit="return confirm('Naozaj chcete vymazať tento produkt?');">

                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

                                <input type="hidden" name="id_product" value="<?= (int) $product['id_product'] ?>">

                                <button type="submit" class="delete-button">
                                    Vymazať produkt
                                </button>

                                <p class="form-message" hidden></p>
                            </form>
                        <?php endif; ?>

                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </main>
    <script src="../../../shared/js/Admin-js/admin-scripts.js"></script>
</body>