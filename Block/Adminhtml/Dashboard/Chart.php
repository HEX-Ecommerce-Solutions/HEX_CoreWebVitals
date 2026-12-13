<?php
namespace HEX\CoreWebVitals\Block\Adminhtml\Dashboard;

use Magento\Backend\Block\Template;
use Magento\Backend\Block\Template\Context;
use HEX\CoreWebVitals\Model\ResourceModel\Vitals as VitalsResource;

class Chart extends Template
{
    protected $vitalsResource;

    public function __construct(Context $context, VitalsResource $vitalsResource, array $data = [])
    {
        parent::__construct($context, $data);
        $this->vitalsResource = $vitalsResource;
    }

    /**
     * Retorna dados formatados para o gráfico (últimos 7 dias, LCP por página)
     */
    public function getChartData(): array
    {
        // Busca dados agregados das últimas 24h (ou últimos 7 dias)
        $data = $this->vitalsResource->getAggregatedMetrics('LCP', 7);
        
        // Formata para o Chart.js
        $labels = [];
        $datasets = [];
        $pages = [];
        
        foreach ($data as $row) {
            $date = $row['date'];
            $page = $row['page_url'];
            $avg = round($row['avg_value'], 2);
            
            if (!in_array($date, $labels)) {
                $labels[] = $date;
            }
            
            if (!isset($pages[$page])) {
                $pages[$page] = [];
            }
            $pages[$page][$date] = $avg;
        }
        
        // Ordena labels (datas)
        sort($labels);
        
        // Monta datasets
        $colors = ['#3498db', '#e74c3c', '#2ecc71', '#f39c12', '#9b59b6'];
        $i = 0;
        foreach ($pages as $page => $values) {
            $dataPoints = [];
            foreach ($labels as $date) {
                $dataPoints[] = $values[$date] ?? null;
            }
            $datasets[] = [
                'label' => substr($page, 0, 30) . (strlen($page) > 30 ? '…' : ''),
                'data' => $dataPoints,
                'borderColor' => $colors[$i % count($colors)],
                'fill' => false,
                'tension' => 0.1
            ];
            $i++;
        }
        
        return [
            'labels' => $labels,
            'datasets' => $datasets
        ];
    }
}
