<?php
namespace Learning\ApiIntegration\Controller\Index;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\Result\RawFactory;
use Learning\ApiIntegration\Block\Home;

class Index extends Action
{
    protected $resultRawFactory;
    protected $homeBlock;

    public function __construct(
        Context $context,
        RawFactory $resultRawFactory,
        Home $homeBlock
    ) {
        $this->resultRawFactory = $resultRawFactory;
        $this->homeBlock = $homeBlock;
        parent::__construct($context);
    }

    public function execute()
    {
        // Option 1 : Utiliser le Layout XML (architecture standard Magento)
        // Décommenter cette ligne pour tester avec le Layout XML
        // return $this->pageFactory->create();
        
        // Option 2 : Méthode actuelle qui fonctionne (Raw + Block direct)
        $result = $this->resultRawFactory->create();

        $html = $this->homeBlock->toHtml();
        $result->setContents($html);
        return $result;
    }
}

/*
Explication :

Namespace : Learning\ApiIntegration\Controller\Index correspond à la structure des dossiers
PageFactory : Permet de créer une page Magento
execute() : Méthode appelée quand on accède à l'URL du contrôleur
L'URL sera : http://rocking.magento.com/apiintegration/index/index
 */