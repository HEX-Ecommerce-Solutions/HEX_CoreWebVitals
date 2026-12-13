<?php
/**
 * HEX Core Web Vitals - Metric Value Column
 *
 * @category    HEX
 * @package     HEX_CoreWebVitals
 * @author      HEX Ecommerce Solutions
 */
namespace HEX\CoreWebVitals\Ui\Component\Listing\Column;

use Magento\Framework\View\Element\UiComponent\ContextInterface;
use Magento\Framework\View\Element\UiComponentFactory;
use Magento\Ui\Component\Listing\Columns\Column;

class MetricValue extends Column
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
        if (!isset($dataSource['data']['items'])) {
            return $dataSource;
        }

        $fieldName = $this->getData('name');
        foreach ($dataSource['data']['items'] as &$item) {
            if (!isset($item[$fieldName]) || $item[$fieldName] === null) {
                $item[$fieldName] = '-';
                continue;
            }

            $val = (float)$item[$fieldName];
            $color = '#333';

            // Lógica de Cores Rigorosa
            if (strpos($fieldName, 'lcp') !== false || strpos($fieldName, 'fcp') !== false) {
                $color = ($val <= 2500) ? '#00a650' : (($val <= 4000) ? '#ff9800' : '#d32f2f');
                $label = number_format($val, 0) . ' ms';
            } elseif (strpos($fieldName, 'cls') !== false) {
                $color = ($val <= 0.1) ? '#00a650' : (($val <= 0.25) ? '#ff9800' : '#d32f2f');
                $label = number_format($val, 3);
            } elseif (strpos($fieldName, 'inp') !== false) {
                $color = ($val <= 200) ? '#00a650' : (($val <= 500) ? '#ff9800' : '#d32f2f');
                $label = number_format($val, 0) . ' ms';
            } elseif (strpos($fieldName, 'ttfb') !== false) {
                // Limiares para Server Response Time
                $color = ($val <= 800) ? '#00a650' : (($val <= 1800) ? '#ff9800' : '#d32f2f');
                $label = number_format($val, 0) . ' ms';
            } else {
                $label = number_format($val, 0) . ' ms';
            }

            $item[$fieldName] = sprintf(
                '<span style="color: %s; font-weight: bold;">%s</span>',
                $color,
                $label
            );
        }
        return $dataSource;
    }
}
