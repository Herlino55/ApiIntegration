<?php
namespace Learning\ApiIntegration\Block;

use Magento\Framework\View\Element\Template;

class Products extends Template
{
    /**
     * Retourne une liste de produits (données statiques pour l'instant)
     * Plus tard, nous les récupérerons depuis une API
     */
    public function getProducts()
    { 
        return [
            [
                'id' => 1,
                'name' => 'Produit 1',
                'price' => '29.99',
                'description' => 'Description du produit 1'
            ],
            [
                'id' => 2,
                'name' => 'Produit 2',
                'price' => '49.99',
                'description' => 'Description du produit 2'
            ],
            [
                'id' => 3,
                'name' => 'Produit 3',
                'price' => '19.99',
                'description' => 'Description du produit 3'
            ]
        ];
    }

    /**
     * Retourne un message de bienvenue
     */
    public function getWelcomeMessage()
    {
        return "Bienvenue sur la page d'intégration API";
    }
}

/*
 Explication :
- `extends Template` : Hérite des fonctionnalités de base des blocs Magento
 `getProducts()` : Retourne des données statiques (tableaux PHP) que nous afficherons
 Plus tard, on modifiera cette méthode pour appeler une API
 */