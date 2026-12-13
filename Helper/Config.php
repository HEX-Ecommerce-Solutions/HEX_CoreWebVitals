<?php
/**
 * HEX Core Web Vitals - Configuration Helper
 *
 * @category    HEX
 * @package     HEX_CoreWebVitals
 * @author      HEX Ecommerce Solutions
 */
namespace HEX\CoreWebVitals\Helper;

use Magento\Framework\App\Helper\AbstractHelper;
use Magento\Framework\App\Helper\Context;
use Magento\Store\Model\ScopeInterface;

class Config extends AbstractHelper
{
    const XML_PATH_ENABLED = 'hex_corewebvitals/general/enabled';
    const XML_PATH_ENVIRONMENT = 'hex_corewebvitals/general/environment';
    const XML_PATH_DEBUG = 'hex_corewebvitals/general/debug';
    const XML_PATH_COLLECT_BOTS = 'hex_corewebvitals/general/collect_bots';
    const XML_PATH_CLEANUP_DAYS = 'hex_corewebvitals/storage/cleanup_days';
    const XML_PATH_USE_QUEUE = 'hex_corewebvitals/queue/enabled';

    /**
     * Verifica se o módulo está habilitado
     *
     * @param int|null $storeId
     * @return bool
     */
    public function isEnabled($storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag(
            self::XML_PATH_ENABLED,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * Retorna o ambiente configurado
     *
     * @param int|null $storeId
     * @return string
     */
    public function getEnvironment($storeId = null): string
    {
        return (string) $this->scopeConfig->getValue(
            self::XML_PATH_ENVIRONMENT,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * Verifica se o modo debug está ativo
     *
     * @param int|null $storeId
     * @return bool
     */
    public function isDebugMode($storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag(
            self::XML_PATH_DEBUG,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * Verifica se deve coletar de bots
     *
     * @param int|null $storeId
     * @return bool
     */
    public function shouldCollectFromBots($storeId = null): bool
    {
        return $this->scopeConfig->isSetFlag(
            self::XML_PATH_COLLECT_BOTS,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * Retorna o número de dias para manter os dados
     *
     * @return int
     */
    public function getCleanupDays(): int
    {
        return (int) $this->scopeConfig->getValue(self::XML_PATH_CLEANUP_DAYS);
    }

    /**
     * Verifica se deve usar fila
     *
     * @return bool
     */
    public function shouldUseQueue(): bool
    {
        return $this->scopeConfig->isSetFlag(self::XML_PATH_USE_QUEUE);
    }
}
