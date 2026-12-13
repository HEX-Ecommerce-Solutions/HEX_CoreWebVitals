<?php
namespace HEX\CoreWebVitals\Model\ResourceModel\Vitals;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;
use HEX\CoreWebVitals\Model\VitalsRepository;
use HEX\CoreWebVitals\Model\ResourceModel\Vitals as VitalsResource;

class Collection extends AbstractCollection
{
    protected $_idFieldName = 'entity_id';

    protected function _construct()
    {
        // Deve apontar para o seu Model (HEX\CoreWebVitals\Model\Vitals)
        $this->_init(
            \HEX\CoreWebVitals\Model\Vitals::class,
            \HEX\CoreWebVitals\Model\ResourceModel\Vitals::class
        );
    }
}
