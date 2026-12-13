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

namespace HEX\CoreWebVitals\Controller\Vitals;

use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\App\CsrfAwareActionInterface;
use Magento\Framework\App\Request\InvalidRequestException;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\Controller\Result\Json;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\MessageQueue\PublisherInterface;
use Magento\Framework\Serialize\Serializer\Json as JsonSerializer;
use Magento\Framework\App\Request\CsrfValidator;
use Magento\Framework\Encryption\EncryptorInterface;
use Magento\Store\Model\StoreManagerInterface;
use HEX\CoreWebVitals\Model\ResourceModel\Vitals as VitalsResource;
use HEX\CoreWebVitals\Model\Validator\MetricValidator;
use Psr\Log\LoggerInterface;

class Collect implements HttpPostActionInterface, CsrfAwareActionInterface
{
    private const CSRF_TOKEN_HEADER = 'X-Hex-Vitals-Token';

    protected $request;
    protected $resultFactory;
    protected $vitalsResource;
    protected $logger;
    protected $scopeConfig;
    protected $publisher;
    protected $jsonSerializer;
    protected $validator;
    protected $csrfValidator;
    protected $storeManager;
    protected $encryptor;

    public function __construct(
        RequestInterface $request,
        ResultFactory $resultFactory,
        VitalsResource $vitalsResource,
        LoggerInterface $logger,
        ScopeConfigInterface $scopeConfig,
        PublisherInterface $publisher,
        JsonSerializer $jsonSerializer,
        MetricValidator $validator,
        CsrfValidator $csrfValidator,
        StoreManagerInterface $storeManager,
        EncryptorInterface $encryptor
    ) {
        $this->request = $request;
        $this->resultFactory = $resultFactory;
        $this->vitalsResource = $vitalsResource;
        $this->logger = $logger;
        $this->scopeConfig = $scopeConfig;
        $this->publisher = $publisher;
        $this->jsonSerializer = $jsonSerializer;
        $this->validator = $validator;
        $this->csrfValidator = $csrfValidator;
        $this->storeManager = $storeManager;
        $this->encryptor = $encryptor;
    }

    /**
     * Generate HMAC-based beacon token using Magento crypt key
     */
    private function generateBeaconToken(): string
    {
        $sessionId = $this->request->getCookie('PHPSESSID', '');
        $hour = date('Y-m-d-H');
        // Uses Magento's crypt key (from env.php) for HMAC
        return hash_hmac('sha256', $sessionId . $hour, $this->encryptor->getCryptKey());
    }

    public function createCsrfValidationException(RequestInterface $request): ?InvalidRequestException
    {
        return null;
    }

    public function validateForCsrf(RequestInterface $request): ?bool
    {
        // Allow if beacon token is present in header OR body
        $tokenHeader = $request->getHeader(self::CSRF_TOKEN_HEADER);
        
        // Para sendBeacon (que não suporta headers customizados),
        // o token pode vir no body como 'beacon_token'
        $content = $request->getContent();
        $bodyToken = null;
        if ($content) {
            try {
                $data = json_decode($content, true);
                $bodyToken = $data['beacon_token'] ?? null;
            } catch (\Exception $e) {
                // Ignore JSON errors
            }
        }

        $expectedToken = $this->generateBeaconToken();
        
        if (($tokenHeader && $tokenHeader === $expectedToken) || 
            ($bodyToken && $bodyToken === $expectedToken)) {
            return true;
        }

        // Fallback: use standard Magento CSRF validation
        return $this->csrfValidator->validate($request);
    }

    public function execute()
    {
        if (!$this->request->isPost()) {
            return $this->jsonResponse(['error' => 'Method not allowed'], 405);
        }

        $content = $this->request->getContent();
        
        if (empty($content)) {
            return $this->jsonResponse(['error' => 'Empty request'], 400);
        }

        try {
            $data = $this->jsonSerializer->unserialize($content);
        } catch (\Exception $e) {
            return $this->jsonResponse(['error' => 'Invalid JSON'], 400);
        }

        $errors = $this->validator->validate($data);
        if (!empty($errors)) {
            $this->logger->warning('HEX CoreWebVitals: Validation failed', [
                'errors' => $errors,
                'data' => $data
            ]);
            return $this->jsonResponse(['error' => 'Invalid data', 'details' => $errors], 400);
        }

        $sanitizedData = $this->sanitizeData($data);

        try {
            if ($this->shouldUseQueue()) {
                $this->publisher->publish(
                    'hex.corewebvitals.metric',
                    $this->jsonSerializer->serialize($sanitizedData)
                );
            } else {
                $this->vitalsResource->saveMetric($sanitizedData);
            }
            
            return $this->jsonResponse(['success' => true]);
        } catch (\Exception $e) {
            $this->logger->error('HEX CoreWebVitals: ' . $e->getMessage(), [
                'exception' => $e,
                'data' => $sanitizedData
            ]);
            return $this->jsonResponse(['error' => 'Internal error'], 500);
        }
    }

    private function sanitizeData(array $data): array
    {
        $pageUrl = $this->sanitizeUrl($data['page_url']);
        return [
            'metric_name'  => $this->sanitizeString($data['name']),
            'metric_value' => (float) $data['value'],
            'metric_rating'=> $data['rating'] ?? 'unknown',
            'page_url'     => $pageUrl,
            'page_url_hash' => hash('sha256', $pageUrl),
            'session_id'   => $this->sanitizeString($data['session_id']),
            'user_agent'   => isset($data['user_agent']) ? substr($this->sanitizeString($data['user_agent']), 0, 255) : null,
            'store_id'     => $this->_storeManager->getStore()->getId(),
        ];
    }

    private function sanitizeString(string $value): string
    {
        return htmlspecialchars(strip_tags($value), ENT_QUOTES, 'UTF-8');
    }

    private function sanitizeUrl(string $url): string
    {
        $url = filter_var($url, FILTER_SANITIZE_URL);
        return substr($url, 0, self::MAX_URL_LENGTH);
    }

    private function shouldUseQueue(): bool
    {
        return $this->scopeConfig->isSetFlag('hex_corewebvitals/queue/enabled');
    }

    protected function jsonResponse(array $data, int $code = 200): Json
    {
        /** @var Json $result */
        $result = $this->resultFactory->create(ResultFactory::TYPE_JSON);
        $result->setHttpResponseCode($code);
        $result->setData($data);
        
        $result->setHeader('X-Content-Type-Options', 'nosniff');
        $result->setHeader('X-Frame-Options', 'DENY');
        $result->setHeader('Content-Type', 'application/json');
        
        return $result;
    }
}
