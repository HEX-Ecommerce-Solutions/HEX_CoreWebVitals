<?php
/**
 * HEX Core Web Vitals - Export CSV Controller
 *
 * @category    HEX
 * @package     HEX_CoreWebVitals
 * @author      HEX Ecommerce Solutions
 */
namespace HEX\CoreWebVitals\Controller\Adminhtml\Pages;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Response\Http\FileFactory;
use Magento\Framework\App\Filesystem\DirectoryList;
use HEX\CoreWebVitals\Model\ResourceModel\Pages\CollectionFactory;

class ExportCsv extends Action
{
    /**
     * @var FileFactory
     */
    protected $fileFactory;

    /**
     * @var CollectionFactory
     */
    protected $collectionFactory;

    /**
     * @param Context $context
     * @param FileFactory $fileFactory
     * @param CollectionFactory $collectionFactory
     */
    public function __construct(
        Context $context,
        FileFactory $fileFactory,
        CollectionFactory $collectionFactory
    ) {
        parent::__construct($context);
        $this->fileFactory = $fileFactory;
        $this->collectionFactory = $collectionFactory;
    }

    /**
     * Check ACL permissions
     *
     * @return bool
     */
    protected function _isAllowed()
    {
        return $this->_authorization->isAllowed('HEX_CoreWebVitals::vitals_export');
    }

    /**
     * Execute action
     *
     * @return \Magento\Framework\App\ResponseInterface
     */
    public function execute()
    {
        $fileName = 'core_web_vitals_pages_' . date('Y-m-d_His') . '.csv';
        
        $collection = $this->collectionFactory->create();
        $collection->addDateRangeFilter(30);
        
        $content = $this->generateCsv($collection);
        
        return $this->fileFactory->create(
            $fileName,
            $content,
            DirectoryList::VAR_DIR,
            'text/csv'
        );
    }

    /**
     * Generate CSV content
     *
     * @param \HEX\CoreWebVitals\Model\ResourceModel\Pages\Collection $collection
     * @return string
     */
    protected function generateCsv($collection)
    {
        $csv = [];
        
        // Header
        $csv[] = [
            'URL da Página',
            'LCP (ms)',
            'INP (ms)',
            'CLS',
            'FCP (ms)',
            'TTFB (ms)',
            'Amostras',
            'Avaliação LCP',
            'Avaliação INP',
            'Avaliação CLS',
            'Avaliação Geral',
            'Última Atualização'
        ];
        
        // Data rows
        foreach ($collection as $item) {
            $csv[] = [
                $item->getData('page_url'),
                number_format($item->getData('avg_lcp'), 0),
                number_format($item->getData('avg_inp'), 0),
                number_format($item->getData('avg_cls'), 3),
                number_format($item->getData('avg_fcp'), 0),
                number_format($item->getData('avg_ttfb'), 0),
                $item->getData('samples'),
                $this->translateRating($item->getData('lcp_rating')),
                $this->translateRating($item->getData('inp_rating')),
                $this->translateRating($item->getData('cls_rating')),
                $this->translateRating($item->getData('overall_rating')),
                $item->getData('last_update')
            ];
        }
        
        // Convert to CSV string
        $output = fopen('php://temp', 'w');
        foreach ($csv as $row) {
            fputcsv($output, $row, ';');
        }
        rewind($output);
        $content = stream_get_contents($output);
        fclose($output);
        
        return $content;
    }

    /**
     * Translate rating
     *
     * @param string $rating
     * @return string
     */
    protected function translateRating($rating)
    {
        $translations = [
            'good' => 'Bom',
            'needs-improvement' => 'Precisa Melhorar',
            'poor' => 'Ruim'
        ];
        
        return $translations[$rating] ?? '-';
    }
}
