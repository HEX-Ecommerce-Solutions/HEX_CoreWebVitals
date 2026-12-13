<?php
/**
 * HEX Core Web Vitals for Magento 2
 *
 * @category    HEX
 * @package     HEX_CoreWebVitals
 * @author      HEX Ecommerce Solutions <contato@hexcommerce.com.br>
 * @license     MIT
 * @link        https://hexcommerce.com.br
 */

namespace HEX\CoreWebVitals\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;
use Magento\Framework\Exception\LocalizedException;
use Psr\Log\LoggerInterface;

class Vitals extends AbstractDb
{
    protected $logger;

    public function __construct(
        \Magento\Framework\Model\ResourceModel\Db\Context $context,
        LoggerInterface $logger,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->logger = $logger;
    }

    protected function _construct()
    {
        $this->_init('hex_core_web_vitals', 'entity_id');
    }

    /**
     * Salva uma métrica no banco de dados
     *
     * @param array $data
     * @return void
     * @throws LocalizedException
     */
    public function saveMetric(array $data): void
    {
        $connection = $this->getConnection();
        $table = $this->getMainTable();
        
        // Campos permitidos
        $allowedFields = [
            'metric_name',
            'metric_value',
            'metric_rating',
            'page_url',
            'page_url_hash',
            'session_id',
            'user_agent',
            'store_id'
        ];
        
        // Filtrar apenas campos permitidos
        $filteredData = array_intersect_key($data, array_flip($allowedFields));
        
        if (empty($filteredData)) {
            throw new LocalizedException(__('No valid data to save'));
        }

        try {
            $connection->insert($table, $filteredData);
        } catch (\Exception $e) {
            $this->logger->critical('HEX CoreWebVitals: Database error', [
                'exception' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw new LocalizedException(
                __('Error saving metric. Please try again later or contact support.')
            );
        }
    }

    /**
     * Retorna dados agregados para gráficos
     *
     * @param array $filters
     * @return array
     */
    public function getMetricsForChart(array $filters = []): array
    {
        $connection = $this->getConnection();
        $select = $connection->select()
            ->from(
                ['main_table' => $this->getMainTable()],
                [
                    'metric_name',
                    'date' => 'DATE(created_at)',
                    'avg_value' => 'AVG(metric_value)'
                ]
            )
            ->group(['metric_name', 'DATE(created_at)'])
            ->order('date DESC')
            ->limit(30);

        if (!empty($filters['metric_name'])) {
            $select->where('metric_name IN (?)', $filters['metric_name']);
        }

        return $connection->fetchAll($select);
    }

    /**
     * Remove registros antigos
     *
     * @param int $days
     * @return int Número de registros removidos
     */
    public function deleteOldRecords(int $days): int
    {
        if ($days <= 0) {
            return 0;
        }

        $connection = $this->getConnection();
        $table = $this->getMainTable();
        
        $condition = [
            'created_at < ?' => $connection->formatDate(
                date('Y-m-d H:i:s', strtotime("-{$days} days"))
            )
        ];
        
        return $connection->delete($table, $condition);
    }

    /**
     * Retorna métricas agregadas por página
     *
     * @param string $metricName
     * @param int $days
     * @return array
     */
    public function getAggregatedMetrics(string $metricName, int $days = 7): array
    {
        $connection = $this->getConnection();
        $select = $connection->select()
            ->from(
                ['main' => $this->getMainTable()],
                [
                    'page_url',
                    'avg_value' => 'AVG(metric_value)',
                    'count' => 'COUNT(*)',
                    'date' => 'DATE(created_at)'
                ]
            )
            ->where('metric_name = ?', $metricName)
            ->where(
                'created_at >= ?',
                $connection->formatDate(date('Y-m-d H:i:s', strtotime("-{$days} days")))
            )
            ->group(['page_url', 'DATE(created_at)'])
            ->order('date DESC')
            ->limit(100);

        return $connection->fetchAll($select);
    }

    /**
     * Retorna as últimas métricas para exibição no grid
     *
     * @param int $limit
     * @return array
     */
    public function getLatestMetrics(int $limit = 100): array
    {
        $connection = $this->getConnection();
        $select = $connection->select()
            ->from($this->getMainTable())
            ->order('created_at DESC')
            ->limit($limit);
        
        return $connection->fetchAll($select);
    }
}
