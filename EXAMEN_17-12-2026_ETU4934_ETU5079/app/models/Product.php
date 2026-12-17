<?php

namespace app\models;

class Product
{
    /**
     * Tous les produits (catalogue complet, comme dans le template HexaShop).
     */
    public static function all()
    {
        return [
            [
                'id'       => 1,
                'name'     => 'Classic Spring',
                'price'    => 120.00,
                'image'    => 'men-01.jpg',
                'alt'      => 'Classic Spring',
                'category' => 'hommes',
            ],
            [
                'id'       => 2,
                'name'     => 'Air Force 1 X',
                'price'    => 90.00,
                'image'    => 'men-02.jpg',
                'alt'      => 'Air Force 1 X',
                'category' => 'hommes',
            ],
            [
                'id'       => 3,
                'name'     => "Love Nana '20",
                'price'    => 150.00,
                'image'    => 'men-03.jpg',
                'alt'      => "Love Nana '20",
                'category' => 'hommes',
            ],
            [
                'id'       => 4,
                'name'     => 'New Green Jacket',
                'price'    => 75.00,
                'image'    => 'women-01.jpg',
                'alt'      => 'New Green Jacket',
                'category' => 'femmes',
            ],
            [
                'id'       => 5,
                'name'     => 'Classic Dress',
                'price'    => 45.00,
                'image'    => 'women-02.jpg',
                'alt'      => 'Classic Dress',
                'category' => 'femmes',
            ],
            [
                'id'       => 6,
                'name'     => 'Spring Collection',
                'price'    => 130.00,
                'image'    => 'women-03.jpg',
                'alt'      => 'Spring Collection',
                'category' => 'femmes',
            ],
            [
                'id'       => 7,
                'name'     => 'School Collection',
                'price'    => 80.00,
                'image'    => 'kid-01.jpg',
                'alt'      => 'School Collection',
                'category' => 'enfants',
            ],
            [
                'id'       => 8,
                'name'     => 'Summer Cap',
                'price'    => 12.00,
                'image'    => 'kid-02.jpg',
                'alt'      => 'Summer Cap',
                'category' => 'enfants',
            ],
            [
                'id'       => 9,
                'name'     => 'Classic Kid',
                'price'    => 30.00,
                'image'    => 'kid-03.jpg',
                'alt'      => 'Classic Kid',
                'category' => 'enfants',
            ],
        ];
    }

    /**
     * Retourne un produit par son ID, ou null s'il n'existe pas.
     */
    public static function find($id)
    {
        foreach (self::all() as $product) {
            if ($product['id'] === $id) {
                return $product;
            }
        }
        return null;
    }

    /**
     * Retourne les produits d'une catégorie donnée.
     */
    public static function byCategory($category)
    {
        $result = [];
        foreach (self::all() as $product) {
            if ($product['category'] === $category) {
                $result[] = $product;
            }
        }
        return $result;
    }

    /**
     * Retourne quelques produits associés (excluant l'ID passé),
     * utilisés pour la section "Vous aimerez aussi".
     */
    public static function related($excludeId, $limit = 3)
    {
        $related = [];
        foreach (self::all() as $product) {
            if ($product['id'] !== $excludeId) {
                $related[] = $product;
            }
        }
        return array_slice(array_values($related), 0, $limit);
    }
}
