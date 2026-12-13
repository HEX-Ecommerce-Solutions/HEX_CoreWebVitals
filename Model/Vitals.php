<?php
/**
 * HEX Core Web Vitals - Model
 *
 * @category    HEX
 * @package     HEX_CoreWebVitals
 * @author      HEX Ecommerce Solutions
 */
namespace HEX\CoreWebVitals\Model;

use Magento\Framework\Model\AbstractModel;

class Vitals extends AbstractModel
{
    /**
     * Initialize resource model
     *
     * @return void
     */
    protected function _construct()
    {
        $this->_init(\HEX\CoreWebVitals\Model\ResourceModel\Vitals::class);
    }
}
