<?php
namespace HEX\CoreWebVitals\Model;

use HEX\CoreWebVitals\Model\ResourceModel\Vitals as VitalsResource;
use Magento\Framework\Stdlib\DateTime\DateTime;
use Magento\Framework\App\CacheInterface;
use Magento\Framework\Serialize\Serializer\Json;

class VitalsRepository
{
    protected VitalsResource $resource;
    protected DateTime $dateTime;
    protected CacheInterface $cache;
    protected Json $json;
    private const CACHE_TTL = 900; // 15 minutos
    private const CACHE_TAG = 'hex_vitals_chart';

    public function __construct(
        VitalsResource $resource,
        DateTime $dateTime,
        CacheInterface $cache,
        Json $json
    ) {
        $this->resource = $resource;
        $this->dateTime = $dateTime;
        $this->cache = $cache;
        $this->json = $json;
    }

    public function save(array $data): void
    {
        $data['created_at'] = $this->dateTime->gmtDate();
        $this->resource->saveMetric($data);
        $this->invalidateCache();
    }

    public function getMetricsForChart(array $filters = []): array
    {
        $cacheKey = 'hex_vitals_metrics_' . md5(json_encode($filters));

        $cached = $this->cache->load($cacheKey);
        if ($cached !== false) {
            return $this->json->unserialize($cached);
        }

        $metrics = $this->resource->getMetricsForChart($filters);

        $this->cache->save(
            $this->json->serialize($metrics),
            $cacheKey,
            [self::CACHE_TAG],
            self::CACHE_TTL
        );

        return $metrics;
    }

    /**
     * Invalida cache relacionado a métricas
     */
    private function invalidateCache(): void
    {
        $this->cache->clean([self::CACHE_TAG]);
    }
}
