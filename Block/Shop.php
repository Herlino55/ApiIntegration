<?php
namespace Learning\ApiIntegration\Block;

use Magento\Framework\View\Element\Template;
use Magento\Framework\View\Element\Template\Context;

class Shop extends Template
{
    public function __construct(Context $context, array $data = [])
    {
        parent::__construct($context, $data);
        $this->setTemplate('Learning_ApiIntegration::shop.phtml');
    }

    public function getProducts()
    {
        return [
            [
                'id' => 1,
                'name' => 'T-Shirt Essentiel Blanc',
                'price' => '29.99',
                'image' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=400',
                'category' => 'unisexe',
                'sizes' => ['XS', 'S', 'M', 'L', 'XL'],
                'colors' => ['Blanc', 'Noir', 'Gris']
            ],
            [
                'id' => 2,
                'name' => 'Jean Slim Noir',
                'price' => '79.99',
                'image' => 'https://images.unsplash.com/photo-1542272604-787c3835535d?w=400',
                'category' => 'homme',
                'sizes' => ['28', '30', '32', '34', '36'],
                'colors' => ['Noir', 'Bleu foncé']
            ],
            [
                'id' => 3,
                'name' => 'Robe Minimaliste',
                'price' => '89.99',
                'image' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?w=400',
                'category' => 'femme',
                'sizes' => ['XS', 'S', 'M', 'L'],
                'colors' => ['Noir', 'Beige']
            ],
            [
                'id' => 4,
                'name' => 'Sweat à Capuche',
                'price' => '59.99',
                'image' => 'https://images.unsplash.com/photo-1556821840-3a63f95609a7?w=400',
                'category' => 'unisexe',
                'sizes' => ['S', 'M', 'L', 'XL'],
                'colors' => ['Gris', 'Noir', 'Blanc']
            ],
            [
                'id' => 5,
                'name' => 'Chemise Oxford',
                'price' => '69.99',
                'image' => 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?w=400',
                'category' => 'homme',
                'sizes' => ['S', 'M', 'L', 'XL'],
                'colors' => ['Blanc', 'Bleu ciel']
            ],
            [
                'id' => 6,
                'name' => 'Veste en Cuir',
                'price' => '199.99',
                'image' => 'https://images.unsplash.com/photo-1551028719-00167b16eac5?w=400',
                'category' => 'unisexe',
                'sizes' => ['S', 'M', 'L', 'XL'],
                'colors' => ['Noir', 'Marron']
            ],
            [
                'id' => 7,
                'name' => 'Pantalon Chino',
                'price' => '64.99',
                'image' => 'https://images.unsplash.com/photo-1473966968600-fa801b869a1a?w=400',
                'category' => 'homme',
                'sizes' => ['28', '30', '32', '34', '36'],
                'colors' => ['Beige', 'Noir', 'Bleu marine']
            ],
            [
                'id' => 8,
                'name' => 'Pull Col Roulé',
                'price' => '54.99',
                'image' => 'https://images.unsplash.com/photo-1576566588028-4147f3842f27?w=400',
                'category' => 'femme',
                'sizes' => ['XS', 'S', 'M', 'L'],
                'colors' => ['Noir', 'Blanc', 'Camel']
            ]
        ];
    }

    public function getCategories()
    {
        return [
            'tous' => 'Tous',
            'homme' => 'Homme',
            'femme' => 'Femme',
            'unisexe' => 'Unisexe'
        ];
    }
}