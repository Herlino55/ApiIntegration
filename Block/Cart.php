<?php
namespace Learning\ApiIntegration\Block;

use Magento\Framework\View\Element\Template;
use Magento\Framework\View\Element\Template\Context;

class Cart extends Template
{
    public function __construct(Context $context, array $data = [])
    {
        parent::__construct($context, $data);
        $this->setTemplate('Learning_ApiIntegration::cart.phtml');
    }
}