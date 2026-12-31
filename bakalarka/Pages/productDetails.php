<?php
require_once __DIR__ . '/../databaseConections/database_ini.php';
require_once __DIR__ . '/../Models/productModel.php';

$productModel = new ProductModel($pdo);

$productId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$productId || $productId <= 0) {
    http_response_code(404);
    exit('Neplatný produkt.');
}

$languageId = $language === 'sk' ? 1 : 2;

$product = $productModel->getProductById($productId, $languageId);

if (!$product) {
    http_response_code(404);
    exit('Produkt sa nenašiel.');
}
?>

<html lang="<?= htmlspecialchars($language) ?>">

<head>
    <title>Produktová galéria</title>
    <?php require_once __DIR__ . '/../phpComponents/header.php'; ?>
    <?php require_once __DIR__ . '/../phpComponents/top-section.php'; ?>

    <link rel="stylesheet" href="../../shared/css/products-gallery.css">
</head>

<body>
    <section class="product-detail">

        <img src="../../shared/imgs/<?= htmlspecialchars($product['obrazok'] ?? '') ?>"
            alt="<?= htmlspecialchars($product['nazov']) ?>">

        <div class="product-info">
            <h1>
                <?= htmlspecialchars($product['nazov']) ?>
            </h1>

            <p>
                <?= htmlspecialchars($product['popisok'] ?? '') ?>
            </p>

            <p>
                <?= htmlspecialchars($product['parametre'] ?? '') ?>
            </p>

            <span>
                <?= htmlspecialchars((string) $product['cena']) ?> €
            </span>
        </div>

    </section>
</body>