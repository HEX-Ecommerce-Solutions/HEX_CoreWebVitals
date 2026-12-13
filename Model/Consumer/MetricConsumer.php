<?php
namespace HEX\CoreWebVitals\Model\Consumer;

use HEX\CoreWebVitals\Model\VitalsRepository;
use Magento\Framework\Serialize\Serializer\Json;
use Psr\Log\LoggerInterface;

class MetricConsumer
{
    protected VitalsRepository $vitalsRepository;
    protected Json $json;
    protected LoggerInterface $logger;

    public function __construct(
        VitalsRepository $vitalsRepository,
        Json $json,
        LoggerInterface $logger
    ) {
        $this->vitalsRepository = $vitalsRepository;
        $this->json = $json;
        $this->logger = $logger;
    }

    public function process(string $message): void
    {
        try {
            $data = $this->json->unserialize($message);

            // User agent já deve vir do frontend no payload
            // Não usar $_SERVER em CLI workers (sempre vazio)
            if (empty($data['user_agent'])) {
                $data['user_agent'] = 'unknown';
            }

            $this->vitalsRepository->save($data);

        } catch (\Throwable $e) {
            $this->logger->error('HEX CoreWebVitals consumer error: ' . $e->getMessage());
        }
    }
}
