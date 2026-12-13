<?php
/**
 * HEX Core Web Vitals - Metric Validator
 *
 * @category    HEX
 * @package     HEX_CoreWebVitals
 * @author      HEX Ecommerce Solutions
 */
namespace HEX\CoreWebVitals\Model\Validator;

class MetricValidator
{
    /**
     * Métricas Core Web Vitals permitidas
     */
    private const ALLOWED_METRICS = ['LCP', 'INP', 'CLS', 'FCP', 'TTFB'];

    /**
     * Ratings permitidos
     */
    private const ALLOWED_RATINGS = ['good', 'needs-improvement', 'poor', 'unknown'];

    /**
     * Valor máximo permitido (1 milhão de ms)
     */
    private const MAX_VALUE = 1000000;

    /**
     * Comprimento máximo de URL
     */
    private const MAX_URL_LENGTH = 2000;

    /**
     * Valida os dados da métrica
     *
     * @param array $data
     * @return array Array de erros (vazio se válido)
     */
    public function validate(array $data): array
    {
        $errors = [];

        // Validar nome da métrica
        if (!isset($data['name'])) {
            $errors[] = 'Metric name is required';
        } elseif (!in_array($data['name'], self::ALLOWED_METRICS, true)) {
            $errors[] = sprintf(
                'Invalid metric name: %s. Allowed: %s',
                $data['name'],
                implode(', ', self::ALLOWED_METRICS)
            );
        }

        // Validar valor
        if (!isset($data['value'])) {
            $errors[] = 'Metric value is required';
        } elseif (!is_numeric($data['value'])) {
            $errors[] = 'Metric value must be numeric';
        } elseif ($data['value'] < 0) {
            $errors[] = 'Metric value cannot be negative';
        } elseif ($data['value'] > self::MAX_VALUE) {
            $errors[] = sprintf('Metric value exceeds maximum allowed (%d)', self::MAX_VALUE);
        }

        // Validar rating (opcional)
        if (isset($data['rating']) && !in_array($data['rating'], self::ALLOWED_RATINGS, true)) {
            $errors[] = sprintf(
                'Invalid rating: %s. Allowed: %s',
                $data['rating'],
                implode(', ', self::ALLOWED_RATINGS)
            );
        }

        // Validar URL
        if (!isset($data['page_url'])) {
            $errors[] = 'Page URL is required';
        } elseif (strlen($data['page_url']) > self::MAX_URL_LENGTH) {
            $errors[] = sprintf('Page URL exceeds maximum length (%d)', self::MAX_URL_LENGTH);
        } elseif (!$this->isValidUrl($data['page_url'])) {
            $errors[] = 'Invalid page URL format';
        }

        // Validar session_id
        if (!isset($data['session_id']) || empty($data['session_id'])) {
            $errors[] = 'Session ID is required';
        }

        return $errors;
    }

    /**
     * Valida se a URL é válida
     *
     * @param string $url
     * @return bool
     */
    private function isValidUrl(string $url): bool
    {
        // Aceita URLs relativas ou absolutas
        if (strpos($url, '/') === 0) {
            return true; // URL relativa
        }

        return filter_var($url, FILTER_VALIDATE_URL) !== false;
    }

    /**
     * Retorna as métricas permitidas
     *
     * @return array
     */
    public function getAllowedMetrics(): array
    {
        return self::ALLOWED_METRICS;
    }
}
