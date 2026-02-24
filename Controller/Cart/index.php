<?php
namespace Learning\ApiIntegration\Controller\Cart;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\Result\RawFactory;
use Learning\ApiIntegration\Block\Cart;

class Index extends Action
{
    protected $resultRawFactory;
    protected $cartBlock;

    public function __construct(
        Context $context,
        RawFactory $resultRawFactory,
        Cart $cartBlock
    ) {
        $this->resultRawFactory = $resultRawFactory;
        $this->cartBlock = $cartBlock;
        parent::__construct($context);
    }

    public function execute()
    {
        $result = $this->resultRawFactory->create();
        $html = $this->cartBlock->toHtml();
        $result->setContents($html);
        return $result;
    }
}