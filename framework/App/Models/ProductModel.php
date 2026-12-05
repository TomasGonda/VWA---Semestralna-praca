<?php

namespace App\Models;

use Framework\Core\Model;

class ProductModel extends Model
{
    protected static ?string $tableName = 'products';
    protected static ?string $primaryKey = 'id_product';

    public ?int $id_product = null;
    public ?string $obrazok = null;
    public ?float $cena = null;
    public ?int $dostupnost = null;

    public ?string $tag_1 = null;
    public ?string $tag_2 = null;
    public ?string $tag_3 = null;

    public static function getAllProductsWithTranslations(): array
    {
        $products = self::getAll(
            null,
            [],
            'dostupnost DESC'
        );

        $result = [];

        foreach ($products as $product) {
            $translations = ProductTranslationModel::getAll(
                'id_product = :id_product',
                ['id_product' => $product->id_product]
            );

            $productData = [
                'id_product' => $product->id_product,
                'obrazok' => $product->obrazok,
                'cena' => $product->cena,
                'dostupnost' => $product->dostupnost,

                'nazov_sk' => null,
                'popisok_sk' => null,
                'parametre_sk' => null,

                'nazov_en' => null,
                'popisok_en' => null,
                'parametre_en' => null,

                'tag_1' => $product->tag_1,
                'tag_2' => $product->tag_2,
                'tag_3' => $product->tag_3
            ];

            foreach ($translations as $translation) {
                if ((int) $translation->language_id === 1) {
                    $productData['nazov_sk'] = $translation->nazov;
                    $productData['popisok_sk'] = $translation->popisok;
                    $productData['parametre_sk'] = $translation->parametre;
                }

                if ((int) $translation->language_id === 2) {
                    $productData['nazov_en'] = $translation->nazov;
                    $productData['popisok_en'] = $translation->popisok;
                    $productData['parametre_en'] = $translation->parametre;
                }
            }

            $result[] = $productData;
        }

        return $result;
    }
}
