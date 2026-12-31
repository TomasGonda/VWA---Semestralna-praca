<?php 
require_once __DIR__ . '/../databaseConections/database_ini.php';
require_once __DIR__ . '/../Models/ProductTagModel.php';

$tagModel = new ProductTagModel();
$productTags = $tagModel->getTags();
?>

<select name="product_tag_<?= (int) $tagNumber ?>" required>

    <?php foreach ($productTags as $tagValue => $tagData): ?>

        <option value="<?= htmlspecialchars($tagValue) ?>"
            <?= ($selectedTag === null && $tagValue === 'no-tag') ||
                $selectedTag === $tagValue ? 'selected' : '' ?>>

            <?= htmlspecialchars($tagData[$language] ?? $tagValue) ?? '' ?>

        </option>

    <?php endforeach; ?>

</select>