<?php
namespace Learning\ApiIntegration\Block;

use Magento\Framework\View\Element\Template;
use Magento\Framework\View\Element\Template\Context;

class Home extends Template
{
    public function __construct(Context $context, array $data = [])
    {
        parent::__construct($context, $data);
        $this->setTemplate('Learning_ApiIntegration::home.phtml');
    }

    public function getCategories()
    {
        return [
            ['name' => 'Homme', 'slug' => 'homme', 'image' => 'https://images.unsplash.com/photo-1490114538077-0a7f8cb49891?w=400'],
            ['name' => 'Femme', 'slug' => 'femme', 'image' => 'https://images.unsplash.com/photo-1483985988355-763728e1935b?w=400'],
            ['name' => 'Accessoires', 'slug' => 'accessoires', 'image' => 'https://images.unsplash.com/photo-1523779917675-b6ed3a42a561?w=400']
        ];
    }
}

/*
 Explication :
- `extends Template` : Hérite des fonctionnalités de base des blocs Magento
 `getProducts()` : Retourne des données statiques (tableaux PHP) que nous afficherons
 Plus tard, on modifiera cette méthode pour appeler une API
 */