<select name="product_tag_<?= (int) $tagNumber ?>" required>
    <option value="no-tag" <?= $selectedTag === null ? 'selected' : '' ?>>Vyberte tag</option>
    <option value="stopky" <?= $selectedTag === 'stopky' ? 'selected' : '' ?>>Stopky</option>
    <option value="futball" <?= $selectedTag === 'futball' ? 'selected' : '' ?>>Futball</option>
    <option value="hokej" <?= $selectedTag === 'hokej' ? 'selected' : '' ?>>Hokej</option>
    <option value="basketball" <?= $selectedTag === 'basketball' ? 'selected' : '' ?>>Basketball</option>
    <option value="banery" <?= $selectedTag === 'banery' ? 'selected' : '' ?>>Baner</option>
    <option value="prislusenstvo" <?= $selectedTag === 'prislusenstvo' ? 'selected' : '' ?>>Príslušenstvo</option>
</select>