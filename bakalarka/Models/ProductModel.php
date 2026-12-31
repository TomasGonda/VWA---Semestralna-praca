<?php
class ProductModel
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function getFiltereredProducts(int $languageId, array $tags = []): array
    {
        $sql = "select p.id_product, p.obrazok, p.cena, p.dostupnost, p.tag_1, p.tag_2, p.tag_3, pt.nazov, pt.popisok
                from products p
                join product_translations pt on p.id_product = pt.id_product
                where pt.language_id = :languageId and p.dostupnost = 1"; 
        $params = [':languageId' => $languageId];

        if (!empty($tags)) {
            $conditions = [];

            foreach ($tags as $index => $tag) {
                $conditions[] = "
                    (p.tag_1 = :tag$index
                    OR p.tag_2 = :tag$index
                    OR p.tag_3 = :tag$index)
                ";

                $params[":tag$index"] = $tag;
            }

            $sql .= " AND (" . implode(' OR ', $conditions) . ")";
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getProductById(int $productId, int $languageId): ?array
{
    $sql = "select
                p.id_product, p.obrazok, p.cena, p.dostupnost, p.tag_1, p.tag_2, p.tag_3,
                pt.nazov, pt.popisok, pt.parametre
            from products p
            join product_translations pt
                on p.id_product = pt.id_product
            where p.id_product = :productId
            and pt.language_id = :languageId";

    $stmt = $this->pdo->prepare($sql);

    $stmt->execute([
        ':productId' => $productId,
        ':languageId' => $languageId
    ]);

    return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
}
}