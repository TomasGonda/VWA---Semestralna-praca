<?php

class ProductTagModel
{
    private array $tags;

    public function __construct()
    {
        $json = file_get_contents(
            __DIR__ . '/../../shared/data/product-tags.json'
        );

        $this->tags = json_decode($json, true);

        if (!is_array($this->tags)) {
            throw new RuntimeException('Nepodarilo sa načítať produktové tagy.');
        }
    }

    public function getTags(): array
    {
        return $this->tags;
    }

    public function getAllowedTags(): array
    {
        return array_keys($this->tags);
    }
}