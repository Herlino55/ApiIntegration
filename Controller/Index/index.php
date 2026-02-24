<?php
namespace Learning\ApiIntegration\Controller\Index;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;

class Index extends Action
{
    protected $pageFactory;

    public function __construct(
        Context $context,
        PageFactory $pageFactory
    ) {
        $this->pageFactory = $pageFactory;
        parent::__construct($context);
    }

    public function execute()
    {
        // Crée et retourne une page
        return $this->pageFactory->create();
    }
}

/*
Explication :

Namespace : Learning\ApiIntegration\Controller\Index correspond à la structure des dossiers
PageFactory : Permet de créer une page Magento
execute() : Méthode appelée quand on accède à l'URL du contrôleur
L'URL sera : http://rocking.magento.com/apiintegration/index/index
 */