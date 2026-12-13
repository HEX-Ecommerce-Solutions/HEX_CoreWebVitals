<?php
namespace HEX\CoreWebVitals\Block\Frontend;

use Magento\Framework\View\Element\Template;
use Magento\Framework\App\State;
use Magento\Framework\App\Config\ScopeConfigInterface;

class VitalsScript extends Template
{
    protected $state;
    protected $scopeConfig;

    public function __construct(
        Template\Context $context,
        State $state,
        ScopeConfigInterface $scopeConfig,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->state = $state;
        $this->scopeConfig = $scopeConfig;
    }

    public function canCollect(): bool
    {
        if ($this->isBot()) {
            return false;
        }

        $enabled = $this->scopeConfig->isSetFlag('hex_corewebvitals/general/enabled');
        if (!$enabled) {
            return false;
        }

        $environment = $this->scopeConfig->getValue('hex_corewebvitals/general/environment');
        if ($environment === 'developer' && $this->state->getMode() !== State::MODE_DEVELOPER) {
            return false;
        }

        return true;
    }

    public function isDebug(): bool
    {
        return $this->scopeConfig->isSetFlag('hex_corewebvitals/general/debug');
    }

    public function getCollectorUrl(): string
    {
        return rtrim($this->_urlBuilder->getUrl('hex_corewebvitals/vitals/collect'), '/');
    }

    /**
     * Generate beacon token para validação CSRF
     */
    public function getBeaconToken(): string
    {
        $sessionId = $this->_request->getCookie('PHPSESSID', '');
        $hour = date('Y-m-d-H');
        return hash('sha256', $sessionId . $hour . 'hex_vitals_secret');
    }

    private function isBot(): bool
    {
        $userAgent = $this->_request->getServer('HTTP_USER_AGENT', '');
        if (empty($userAgent)) {
            return true;
        }

        $botPatterns = ['bot', 'crawl', 'spider', 'googlebot', 'bingbot', 'yandex', 'facebook', 'ahrefs'];
        $userAgentLower = strtolower($userAgent);

        foreach ($botPatterns as $pattern) {
            if (strpos($userAgentLower, $pattern) !== false) {
                return true;
            }
        }
        return false;
    }
}
