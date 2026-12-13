<?php
namespace HEX\CoreWebVitals\Model\ResourceModel\Pages;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;
use Magento\Framework\DB\Sql\Expression as SqlExpression;

class Collection extends AbstractCollection
{
    /**
     * @var string
     */
    protected $_idFieldName = 'entity_id';

    /**
     * Define resource model
     */
    protected function _construct()
    {
        // Usamos DataObject pois esta coleção é baseada em agregações (AVG/COUNT)
        $this->_init(
            \Magento\Framework\DataObject::class,
            \HEX\CoreWebVitals\Model\ResourceModel\Vitals::class
        );
    }

    /**
     * Prepara a consulta SQL com médias e classificação rigorosa
     */
    protected function _initSelect()
    {
        parent::_initSelect();

        $avgLcp = 'AVG(CASE WHEN metric_name = "LCP" THEN metric_value END)';
        $avgInp = 'AVG(CASE WHEN metric_name = "INP" THEN metric_value END)';
        $avgCls = 'AVG(CASE WHEN metric_name = "CLS" THEN metric_value END)';

        $this->getSelect()->reset(\Magento\Framework\DB\Select::COLUMNS)
            ->columns([
                'page_url'    => 'main_table.page_url',
                'samples'     => new SqlExpression('COUNT(*)'),
                'last_update' => new SqlExpression('MAX(main_table.created_at)'),
                'avg_lcp'     => new SqlExpression($avgLcp),
                'avg_inp'     => new SqlExpression($avgInp),
                'avg_cls'     => new SqlExpression($avgCls),
                'avg_fcp'     => new SqlExpression('AVG(CASE WHEN metric_name = "FCP" THEN metric_value END)'),
                'avg_ttfb'    => new SqlExpression('AVG(CASE WHEN metric_name = "TTFB" THEN metric_value END)'),
                
                // Lógica Rigorosa do Google (Worst-Case Scenario)
                'overall_rating' => new SqlExpression("CASE 
                    WHEN ($avgLcp > 4000 OR $avgInp > 500 OR $avgCls > 0.25) THEN 'poor'
                    WHEN ($avgLcp > 2500 OR $avgInp > 200 OR $avgCls > 0.1) THEN 'needs-improvement'
                    ELSE 'good'
                END")
            ])
            ->group('main_table.page_url');

        return $this;
    }

    /**
     * Filtro de período (Ex: últimos 30 dias)
     */
    public function addDateRangeFilter($days = 30)
    {
        if ($days > 0) {
            $this->getSelect()->where(
                'main_table.created_at >= DATE_SUB(NOW(), INTERVAL ? DAY)',
                (int)$days
            );
        }
        return $this;
    }

    /**
     * Filtro por status (Good/Poor/Needs Improvement)
     */
    public function addRatingFilter($rating)
    {
        if ($rating) {
            $this->getSelect()->having('overall_rating = ?', $rating);
        }
        return $this;
    }
}
