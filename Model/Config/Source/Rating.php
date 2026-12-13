<?php
/**
 * HEX Core Web Vitals - Rating Source Model
 *
 * @category    HEX
 * @package     HEX_CoreWebVitals
 * @author      HEX Ecommerce Solutions
 */
namespace HEX\CoreWebVitals\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

class Rating implements OptionSourceInterface
{
    /**
     * Get options
     *
     * @return array
     */
    public function toOptionArray()
    {
        return [
            ['value' => '', 'label' => __('-- Todas as Avaliações --')],
            ['value' => 'good', 'label' => __('✓ Bom')],
            ['value' => 'needs-improvement', 'label' => __('⚠ Precisa Melhorar')],
            ['value' => 'poor', 'label' => __('✗ Ruim')]
        ];
    }
}
