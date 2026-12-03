<?php

declare(strict_types=1);

namespace MageOS\StoreLocator\Block;

use Magento\Framework\Serialize\Serializer\Json;
use Magento\Framework\View\Element\Template;
use Magento\Framework\View\Element\Template\Context;
use MageOS\StoreLocator\Api\Data\StoreInterface;
use MageOS\StoreLocator\Model\Config;
use MageOS\StoreLocator\Model\ResourceModel\Store\CollectionFactory;

class StoreLocator extends Template
{
    protected $_template = 'MageOS_StoreLocator::index.phtml';

    public function __construct(
        Context $context,
        private readonly Config $config,
        private readonly CollectionFactory $collectionFactory,
        private readonly Json $json,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    public function getProvider(): string
    {
        return $this->config->getProvider();
    }

    public function isGoogle(): bool
    {
        return $this->getProvider() === Config::PROVIDER_GOOGLE;
    }

    public function getGoogleApiKey(): string
    {
        return $this->config->getGoogleApiKey();
    }

    public function isGeolocationEnabled(): bool
    {
        return $this->config->isGeolocationEnabled();
    }

    public function getGoogleMapsUrl(): string
    {
        return 'https://maps.googleapis.com/maps/api/js?key='
            . rawurlencode($this->getGoogleApiKey())
            . '&libraries=marker&loading=async&callback=mageosStoreLocatorInit';
    }

    /**
     * Map options consumed by the frontend script.
     */
    public function getMapConfigJson(): string
    {
        return $this->json->serialize([
            'provider' => $this->getProvider(),
            'zoom' => $this->config->getDefaultZoom(),
            'searchRadius' => $this->config->getSearchRadius(),
            'distanceUnit' => $this->config->getDistanceUnit(),
            'geolocation' => $this->config->isGeolocationEnabled(),
            'googleApiKey' => $this->getGoogleApiKey(),
            'mapId' => $this->config->getGoogleMapId(),
            'holidays' => $this->config->getHolidays(),
        ]);
    }

    /**
     * Active stores (with coordinates) as JSON for the map markers.
     */
    public function getStoresJson(): string
    {
        $currentStoreId = (int) $this->_storeManager->getStore()->getId();
        $collection = $this->collectionFactory->create();
        $collection->addFieldToFilter(StoreInterface::STATUS, 1)
            ->addFieldToFilter(StoreInterface::LATITUDE, ['notnull' => true])
            ->addFieldToFilter(StoreInterface::LONGITUDE, ['notnull' => true])
            ->setOrder(StoreInterface::POSITION, 'ASC');

        $defaultHours = $this->config->getDefaultHours();
        $stores = [];
        /** @var \MageOS\StoreLocator\Model\Store $store */
        foreach ($collection as $store) {
            if (!$this->isVisibleInStoreView($store->getStoreViews(), $currentStoreId)) {
                continue;
            }

            $stores[] = [
                'id' => (int) $store->getId(),
                'name' => (string) $store->getName(),
                'lat' => (float) $store->getLatitude(),
                'lng' => (float) $store->getLongitude(),
                'street' => (string) $store->getStreet(),
                'city' => (string) $store->getCity(),
                'postcode' => (string) $store->getPostcode(),
                'region' => (string) $store->getRegion(),
                'country' => (string) $store->getCountryId(),
                'phone' => (string) $store->getPhone(),
                'email' => (string) $store->getEmail(),
                'website' => (string) $store->getWebsite(),
                'description' => (string) $store->getDescription(),
                'hours' => $this->resolveHours($this->decodeHours($store->getOpeningHours()), $defaultHours),
            ];
        }

        return $this->json->serialize($stores);
    }

    private function isVisibleInStoreView(?string $storeViews, int $currentStoreId): bool
    {
        $storeViews = trim((string) $storeViews);
        if ($storeViews === '') {
            return true; // no restriction → all store views
        }

        $ids = array_map('intval', array_filter(array_map('trim', explode(',', $storeViews)), 'strlen'));

        return in_array(0, $ids, true) || in_array($currentStoreId, $ids, true);
    }

    /**
     * A store without its own opening hours (none set for any day) uses the default hours from the configuration.
     */
    private function resolveHours(array $hours, array $defaultHours): array
    {
        foreach ($hours as $value) {
            if (is_string($value) && trim($value) !== '') {
                return $hours;
            }
        }

        return $defaultHours;
    }

    private function decodeHours(?string $hours): array
    {
        $hours = trim((string) $hours);
        if ($hours === '') {
            return [];
        }

        try {
            $decoded = $this->json->unserialize($hours);
        } catch (\InvalidArgumentException $e) {
            return [];
        }

        return is_array($decoded) ? $decoded : [];
    }
}
