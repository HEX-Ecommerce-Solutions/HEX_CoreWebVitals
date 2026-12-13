<?php
namespace HEX\CoreWebVitals\Block\Adminhtml\Dashboard;

use Magento\Backend\Block\Template;
use Magento\Backend\Block\Template\Context;
use HEX\CoreWebVitals\Model\ResourceModel\Vitals as VitalsResource;

class Vitals extends Template
{
    protected $vitalsResource;

    public function __construct(Context $context, VitalsResource $vitalsResource, array $data = [])
    {
        parent::__construct($context, $data);
        $this->vitalsResource = $vitalsResource;
    }

    public function getMetrics(): array
    {
        return $this->vitalsResource->getLatestMetrics(200);
    }

    public function getRatingClass(string $rating): string
    {
        return match ($rating) {
            'good' => 'metric-good',
            'needs-improvement' => 'metric-average',
            'poor' => 'metric-poor',
            default => ''
        };
    }
}
