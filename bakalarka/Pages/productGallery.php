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
    <section class="product-section">
        <div class="product-grid">

            <?php foreach ($products as $product): ?>
                <div class="product-card">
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
                </div>

            <?php endforeach; ?>

        </div>

    </section>
</body>