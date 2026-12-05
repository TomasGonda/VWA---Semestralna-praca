<?php
$view->setLayout(null);
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produkty | Administrácia LGR</title>

    <link rel="stylesheet" href="<?= $link->asset('css/global.css') ?>">
    <link rel="stylesheet" href="<?= $link->asset('css/Admin/adminInterface.css') ?>">

    <script>
        const BASE_URL = "";
    </script>
</head>

<body>
    <main>
        <div class="admin-messages">
            <h1>Správa Produktov</h1>
            <a href="<?= $link->url("home.index") ?>">Späť na hlavnú stránku</a>
            <div class="form-list">
                <p id="contact-message" class="form-message" hidden></p>
                <article class="form-card">
                    <h2>Hľadať</h2>
                    <form id="product-search">
                        <input type="search" id="search-input" placeholder="Zadaj tag prekladu...">
                        <button type="submit">Hľadať</button>
                    </form>
                    <p id="search-message" hidden></p>
                </article>
                <article class="form-card">
                    <h2>Vytvoriť nový produkt</h2>

                    <form class="admin-form create-product" data-url="<?= $link->url("admin.createProduct") ?>"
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
                            <select name="product_tag_3" required>
                                <option value="no-tag">Vyberte tag</option>
                                <option value="stopky">Stopky</option>
                                <option value="futball">Futball</option>
                                <option value="hokej">Hokej</option>
                                <option value="basketball">Basketball</option>
                                <option value="banery">Baner</option>
                                <option value="prislusenstvo">Príslušenstvo</option>
                            </select>

                            <label>Tag 2:</label><br>
                            <select name="product_tag_3" required>
                                <option value="no-tag">Vyberte tag</option>
                                <option value="stopky">Stopky</option>
                                <option value="futball">Futball</option>
                                <option value="hokej">Hokej</option>
                                <option value="basketball">Basketball</option>
                                <option value="banery">Baner</option>
                                <option value="prislusenstvo">Príslušenstvo</option>
                            </select>

                            <label>Tag 3:</label><br>
                            <select name="product_tag_3" required>
                                <option value="no-tag">Vyberte tag</option>
                                <option value="stopky">Stopky</option>
                                <option value="futball">Futball</option>
                                <option value="hokej">Hokej</option>
                                <option value="basketball">Basketball</option>
                                <option value="banery">Baner</option>
                                <option value="prislusenstvo">Príslušenstvo</option>
                            </select>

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

                        <form class="admin-form edit-product" data-url="<?= $link->url("admin.updateProduct") ?>"
                            method="POST">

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
                                <textarea
                                    name="product_parameters_form_sk"><?= htmlspecialchars($product['parametre_sk'] ?? '') ?></textarea>

                                <label>Name (EN):</label>
                                <input type="text" name="product_name_form_en"
                                    value="<?= htmlspecialchars($product['nazov_en'] ?? '') ?>" required>

                                <label>Description (EN):</label>
                                <textarea
                                    name="product_note_form_en"><?= htmlspecialchars($product['popisok_en'] ?? '') ?></textarea>

                                <label>Parameters (EN):</label>
                                <textarea
                                    name="product_parameters_form_en"><?= htmlspecialchars($product['parametre_en'] ?? '') ?></textarea>

                                <label>Obrázok:</label>

                                <input type="text" name="obrazok"
                                    value="<?= htmlspecialchars($product['obrazok'] ?? '') ?>">

                                <img src="<?= $link->asset('imgs/' . htmlspecialchars($product['obrazok'] ?? '')) ?>"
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
                                </select>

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
    <script src="<?= $link->asset('js/Admin-js/admin-scripts.js') ?>" defer></script>
</body>