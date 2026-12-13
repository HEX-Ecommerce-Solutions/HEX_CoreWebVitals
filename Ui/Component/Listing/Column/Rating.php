<?php
/**
 * HEX Core Web Vitals - Rating Column
 *
 * @category    HEX
 * @package     HEX_CoreWebVitals
 * @author      HEX Ecommerce Solutions
 */
namespace HEX\CoreWebVitals\Ui\Component\Listing\Column;

use Magento\Framework\View\Element\UiComponent\ContextInterface;
use Magento\Framework\View\Element\UiComponentFactory;
use Magento\Ui\Component\Listing\Columns\Column;

class Rating extends Column
{
    /**
     * @param ContextInterface $context
     * @param UiComponentFactory $uiComponentFactory
     * @param array $components
     * @param array $data
     */
    public function __construct(
        ContextInterface $context,
        UiComponentFactory $uiComponentFactory,
        array $components = [],
        array $data = []
    ) {
        parent::__construct($context, $uiComponentFactory, $components, $data);
    }

    /**
     * Prepare Data Source
     *
     * @param array $dataSource
     * @return array
     */
    public function prepareDataSource(array $dataSource)
    {
        if (isset($dataSource['data']['items'])) {
            $fieldName = $this->getData('name');
            
            foreach ($dataSource['data']['items'] as &$item) {
                if (isset($item[$fieldName])) {
                    $rating = $item[$fieldName];
                    $item[$fieldName] = $this->formatRating($rating);
                }
            }
        }

        return $dataSource;
    }

    /**
     * Format rating with color and label
     *
     * @param string $rating
     * @return string
     */
    protected function formatRating($rating)
    {
        // Mapeamento de Cores: Verde, Laranja, Vermelho
        $map = [
            'good' => [
                'color' => '#00a650',
                'label' => '● Bom'
            ],
            'needs-improvement' => [
                'color' => '#ff9800',
                'label' => '● Regular'
            ],
            'poor' => [
                'color' => '#d32f2f',
                'label' => '● Ruim'
            ]
        ];

        if (isset($map[$rating])) {
            return sprintf(
                '<span style="color: %s; font-weight: bold;">%s</span>',
                $map[$rating]['color'],
                $map[$rating]['label']
            );
        }

        return '<span style="color: #999;">-</span>';
    }
}
