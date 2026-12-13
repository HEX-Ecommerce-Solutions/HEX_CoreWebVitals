<?php
namespace HEX\CoreWebVitals\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;
use Magento\Framework\App\State;

class Environment implements OptionSourceInterface
{
    public function toOptionArray()
    {
        return [
            ['value' => 'developer', 'label' => __('Apenas modo developer')],
            ['value' => 'all', 'label' => __('Todos os ambientes (incluindo produção)')],
        ];
    }
}
