<?php
namespace Learning\ApiIntegration\Controller\Shop;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\Controller\Result\RawFactory;
use Learning\ApiIntegration\Block\Shop;

class Index extends Action
{
    protected $resultRawFactory;
    protected $shopBlock;

    public function __construct(
        Context $context,
        RawFactory $resultRawFactory,
        Shop $shopBlock
    ) {
        $this->resultRawFactory = $resultRawFactory;
        $this->shopBlock = $shopBlock;
        parent::__construct($context);
    }

    public function execute()
    {
        $result = $this->resultRawFactory->create();
        $html = $this->shopBlock->toHtml();
        $result->setContents($html);
        return $result;
    }
}