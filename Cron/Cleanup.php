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

namespace HEX\CoreWebVitals\Cron;

use Magento\Framework\App\Config\ScopeConfigInterface;
use HEX\CoreWebVitals\Model\ResourceModel\Vitals as VitalsResource;
use Psr\Log\LoggerInterface;

class Cleanup
{
    /**
     * @var ScopeConfigInterface
     */
    protected $scopeConfig;
    
    /**
     * @var VitalsResource
     */
    protected $vitalsResource;
    
    /**
     * @var LoggerInterface
     */
    protected $logger;

    /**
     * @param ScopeConfigInterface $scopeConfig
     * @param VitalsResource $vitalsResource
     * @param LoggerInterface $logger
     */
    public function __construct(
        ScopeConfigInterface $scopeConfig,
        VitalsResource $vitalsResource,
        LoggerInterface $logger
    ) {
        $this->scopeConfig = $scopeConfig;
        $this->vitalsResource = $vitalsResource;
        $this->logger = $logger;
    }

    /**
     * Executa limpeza de registros antigos
     *
     * @return void
     */
    public function execute()
    {
        try {
            $days = (int) $this->scopeConfig->getValue('hex_corewebvitals/storage/cleanup_days');
            
            if ($days <= 0) {
                $this->logger->info('HEX Core Web Vitals: Cleanup desabilitado (dias = 0)');
                return;
            }

            $startTime = microtime(true);
            $deleted = $this->vitalsResource->deleteOldRecords($days);
            $duration = round(microtime(true) - $startTime, 2);
            
            $this->logger->info(sprintf(
                'HEX Core Web Vitals: %d registros removidos em %s segundos (mais antigos que %d dias)',
                $deleted,
                $duration,
                $days
            ));
            
        } catch (\Exception $e) {
            $this->logger->error('HEX Core Web Vitals cleanup error: ' . $e->getMessage(), [
                'exception' => $e
            ]);
            throw $e;
        }
    }
}
