<?php

declare(strict_types=1);

namespace MageOS\StoreLocator\Model\Store;

use Magento\Framework\App\Request\DataPersistorInterface;
use Magento\Framework\Serialize\Serializer\Json;
use Magento\Ui\DataProvider\AbstractDataProvider;
use MageOS\StoreLocator\Api\Data\StoreInterface;
use MageOS\StoreLocator\Model\ResourceModel\Store\Collection;
use MageOS\StoreLocator\Model\ResourceModel\Store\CollectionFactory;

class DataProvider extends AbstractDataProvider
{
    /** @var array<int, array<string, mixed>>|null */
    private ?array $loadedData = null;

    public function __construct(
        string $name,
        string $primaryFieldName,
        string $requestFieldName,
        CollectionFactory $collectionFactory,
        private readonly Json $json,
        private readonly DataPersistorInterface $dataPersistor,
        array $meta = [],
        array $data = []
    ) {
        $this->collection = $collectionFactory->create();
        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data);
    }

    public function getData(): array
    {
        if ($this->loadedData !== null) {
            return $this->loadedData;
        }

        $this->loadedData = [];

        /** @var \MageOS\StoreLocator\Model\Store $store */
        foreach ($this->collection->getItems() as $store) {
            $itemData = $store->getData();
            $itemData['hours'] = $this->decodeHours($store->getData(StoreInterface::OPENING_HOURS));
            if (!empty($itemData[StoreInterface::STORE_VIEWS])) {
                $itemData[StoreInterface::STORE_VIEWS] = explode(',', (string) $itemData[StoreInterface::STORE_VIEWS]);
            }
            $this->loadedData[$store->getId()] = $itemData;
        }

        $persisted = $this->dataPersistor->get('storelocator_store');
        if (!empty($persisted)) {
            $storeId = $persisted[StoreInterface::STORE_ID] ?? null;
            $this->loadedData[$storeId] = $persisted;
            $this->dataPersistor->clear('storelocator_store');
        }

        return $this->loadedData;
    }

    private function decodeHours($value): array
    {
        $value = trim((string) $value);
        if ($value === '') {
            return [];
        }

        try {
            $decoded = $this->json->unserialize($value);
        } catch (\InvalidArgumentException $e) {
            return [];
        }

        return is_array($decoded) ? $decoded : [];
    }
}
