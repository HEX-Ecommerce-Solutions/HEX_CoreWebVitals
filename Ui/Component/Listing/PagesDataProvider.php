<?php
namespace HEX\CoreWebVitals\Ui\Component\Listing;

use Magento\Ui\DataProvider\AbstractDataProvider;
use HEX\CoreWebVitals\Model\ResourceModel\Pages\CollectionFactory;

class PagesDataProvider extends AbstractDataProvider
{
    /**
     * @var array
     */
    protected $loadedData;

    /**
     * @param string $name
     * @param string $primaryFieldName
     * @param string $requestFieldName
     * @param CollectionFactory $collectionFactory
     * @param array $meta
     * @param array $data
     */
    public function __construct(
        $name,
        $primaryFieldName,
        $requestFieldName,
        CollectionFactory $collectionFactory,
        array $meta = [],
        array $data = []
    ) {
        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data);
        $this->collection = $collectionFactory->create();
    }

    /**
     * Retorna os dados para o UI Component (Grid)
     */
    public function getData()
    {
        if (isset($this->loadedData)) {
            return $this->loadedData;
        }

        // O SQL já está pronto dentro do _initSelect da Collection
        $items = $this->collection->toArray();

        $this->loadedData = [
            'totalRecords' => $this->collection->getSize(),
            'items' => array_values($items['items'] ?? [])
        ];

        return $this->loadedData;
    }
}
