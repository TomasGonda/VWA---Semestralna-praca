<?php
require_once __DIR__ . '/../databaseConections/database_ini.php';
require_once __DIR__ . '/../Models/productModel.php';

$productModel = new ProductModel($pdo);

$languageId = $language === 'sk' ? 1 : 2;

$products = $productModel->getFiltereredProducts($languageId);
?>

<html lang="<?= htmlspecialchars($language) ?>">

<head>
    <title>Produktová galéria</title>
    <?php require_once __DIR__ . '/../phpComponents/header.php'; ?>
    <?php require_once __DIR__ . '/../phpComponents/top-section.php'; ?>

    <link rel="stylesheet" href="../../shared/css/products-gallery.css">
</head>

<body>
    <!-- TODO - Add filter and translations -->
    <section class="filter-section">
        <div class="filter-card">
            <form method="POST">

                <label>
                    <input type="checkbox" name="tags[]" value="stopky">
                    Stopky
                </label>

                <label>
                    <input type="checkbox" name="tags[]" value="futball">
                    Futbal
                </label>

                <label>
                    <input type="checkbox" name="tags[]" value="hokej">
                    Hokej
                </label>

                <button type="submit">Filtrovať</button>

            </form>
        </div>
    </section>
    <section class="product-section">
        <div class="product-grid">

            <?php foreach ($products as $product): ?>
                <a href="productDetails.php?id=<?= (int) $product['id_product'] ?>" class="product-card">

                    <img src="../../shared/imgs/<?= htmlspecialchars($product['obrazok'] ?? '') ?>"
                        alt="<?= htmlspecialchars($product['nazov']) ?>">

                    <h3>
                        <?= htmlspecialchars($product['nazov']) ?>
                    </h3>

                    <p>
                        <?= htmlspecialchars($product['popisok'] ?? '') ?>
                    </p>

                    <span>
                        <?= htmlspecialchars((string) $product['cena']) ?> €
                    </span>

                </a>

            <?php endforeach; ?>

        </div>

    </section>
</body>