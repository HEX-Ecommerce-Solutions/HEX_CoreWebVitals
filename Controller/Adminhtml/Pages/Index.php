<?php
/**
 * HEX Core Web Vitals - Pages Grid Controller
 *
 * @category    HEX
 * @package     HEX_CoreWebVitals
 * @author      HEX Ecommerce Solutions
 */
namespace HEX\CoreWebVitals\Controller\Adminhtml\Pages;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;

class Index extends Action
{
    /**
     * @var PageFactory
     */
    protected $resultPageFactory;

    /**
     * @param Context $context
     * @param PageFactory $resultPageFactory
     */
    public function __construct(
        Context $context,
        PageFactory $resultPageFactory
    ) {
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

    /**
     * Execute action
     *
     * @return \Magento\Framework\View\Result\Page
     */
    public function execute()
    {
        /** @var \Magento\Framework\View\Result\Page $resultPage */
        $resultPage = $this->resultPageFactory->create();
        $resultPage->setActiveMenu('HEX_CoreWebVitals::pages');
        $resultPage->addBreadcrumb(__('HEX'), __('HEX'));
        $resultPage->addBreadcrumb(__('Core Web Vitals'), __('Core Web Vitals'));
        $resultPage->addBreadcrumb(__('Páginas Monitoradas'), __('Páginas Monitoradas'));
        $resultPage->getConfig()->getTitle()->prepend(__('Páginas Monitoradas - Core Web Vitals'));
        
        return $resultPage;
    }
}
