<?php
namespace HEX\CoreWebVitals\Controller\Adminhtml\Vitals;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;

class Index extends Action
{
    protected PageFactory $resultPageFactory;

    public function __construct(Context $context, PageFactory $resultPageFactory)
    {
        parent::__construct($context);
        $this->resultPageFactory = $resultPageFactory;
    }

    /**
     * Check ACL permissions
     *
     * @return bool
     */
    protected function _isAllowed()
    {
        return $this->_authorization->isAllowed('HEX_CoreWebVitals::vitals_view');
    }

    public function execute()
    {
        $resultPage = $this->resultPageFactory->create();
        $resultPage->setActiveMenu('HEX_CoreWebVitals::vitals');
        $resultPage->addBreadcrumb(__('Core Web Vitals'), __('Core Web Vitals'));
        $resultPage->getConfig()->getTitle()->prepend(__('Core Web Vitals Dashboard'));
        return $resultPage;
    }
}
