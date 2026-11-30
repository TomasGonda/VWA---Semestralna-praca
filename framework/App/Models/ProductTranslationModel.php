<?php

namespace App\Models;

use Framework\Core\Model;

class ProductTranslationModel extends Model
{
    protected static ?string $tableName = 'product_translations';
    protected static ?string $primaryKey = null;

    public ?int $id_product = null;
    public ?int $language_id = null;
    public ?string $nazov = null;
    public ?string $popisok = null;
    public ?string $parametre = null;
}
