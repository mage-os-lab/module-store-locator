<?php

declare(strict_types=1);

namespace MageOS\StoreLocator\Model;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Encryption\EncryptorInterface;
use Magento\Store\Model\ScopeInterface;

class Config
{
    public const XML_ENABLED = 'storelocator/general/enabled';
    public const XML_ROUTE = 'storelocator/general/route';
    public const XML_PROVIDER = 'storelocator/map/provider';
    public const XML_GOOGLE_API_KEY = 'storelocator/map/google_api_key';
    public const XML_GOOGLE_MAP_ID = 'storelocator/map/google_map_id';
    public const XML_DEFAULT_ZOOM = 'storelocator/map/default_zoom';
    public const XML_SEARCH_RADIUS = 'storelocator/map/search_radius';
    public const XML_DISTANCE_UNIT = 'storelocator/map/distance_unit';
    public const XML_ENABLE_GEOLOCATION = 'storelocator/map/enable_geolocation';
    public const XML_OPEN_HOURS = 'storelocator/open_hours/';
    public const XML_HOLIDAYS = 'storelocator/holidays/dates';

    public const DAYS = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];

    public const PROVIDER_GOOGLE = 'googlemaps';
    public const PROVIDER_OSM = 'openmaps';

    public const DEFAULT_ROUTE = 'storelocator';

    public function __construct(
        private readonly ScopeConfigInterface $scopeConfig,
        private readonly EncryptorInterface $encryptor
    ) {
    }

    public function isEnabled($scope = ScopeInterface::SCOPE_STORE, $scopeCode = null): bool
    {
        return $this->scopeConfig->isSetFlag(self::XML_ENABLED, $scope, $scopeCode);
    }

    public function getRoute($scope = ScopeInterface::SCOPE_STORE, $scopeCode = null): string
    {
        $route = trim((string) $this->scopeConfig->getValue(self::XML_ROUTE, $scope, $scopeCode));
        $route = trim($route, '/');

        return $route !== '' ? $route : self::DEFAULT_ROUTE;
    }

    public function getProvider($scope = ScopeInterface::SCOPE_STORE, $scopeCode = null): string
    {
        $provider = (string) $this->scopeConfig->getValue(self::XML_PROVIDER, $scope, $scopeCode);

        return $provider !== '' ? $provider : self::PROVIDER_GOOGLE;
    }

    public function getGoogleApiKey($scope = ScopeInterface::SCOPE_STORE, $scopeCode = null): string
    {
        $value = (string) $this->scopeConfig->getValue(self::XML_GOOGLE_API_KEY, $scope, $scopeCode);

        if ($value === '') {
            return '';
        }

        return (string) $this->encryptor->decrypt($value);
    }

    public function getGoogleMapId($scope = ScopeInterface::SCOPE_STORE, $scopeCode = null): string
    {
        return trim((string) $this->scopeConfig->getValue(self::XML_GOOGLE_MAP_ID, $scope, $scopeCode));
    }

    public function getDefaultZoom($scope = ScopeInterface::SCOPE_STORE, $scopeCode = null): int
    {
        $zoom = (int) $this->scopeConfig->getValue(self::XML_DEFAULT_ZOOM, $scope, $scopeCode);

        return $zoom > 0 ? $zoom : 12;
    }

    public function getSearchRadius($scope = ScopeInterface::SCOPE_STORE, $scopeCode = null): float
    {
        $radius = (float) $this->scopeConfig->getValue(self::XML_SEARCH_RADIUS, $scope, $scopeCode);

        return $radius > 0 ? $radius : 50.0;
    }

    public function getDistanceUnit($scope = ScopeInterface::SCOPE_STORE, $scopeCode = null): string
    {
        $unit = (string) $this->scopeConfig->getValue(self::XML_DISTANCE_UNIT, $scope, $scopeCode);

        return $unit !== '' ? $unit : 'km';
    }

    public function isGeolocationEnabled($scope = ScopeInterface::SCOPE_STORE, $scopeCode = null): bool
    {
        return $this->scopeConfig->isSetFlag(self::XML_ENABLE_GEOLOCATION, $scope, $scopeCode);
    }

    /**
     * Default opening hours, in the same format as the per-store hours: day => "HH:MM-HH:MM" ('' = closed).
     *
     * @return array<string, string>
     */
    public function getDefaultHours($scope = ScopeInterface::SCOPE_STORE, $scopeCode = null): array
    {
        $hours = [];
        foreach (self::DAYS as $day) {
            $path = self::XML_OPEN_HOURS . $day;
            $open = trim((string) $this->scopeConfig->getValue($path . '_open', $scope, $scopeCode));
            $close = trim((string) $this->scopeConfig->getValue($path . '_close', $scope, $scopeCode));
            $enabled = $this->scopeConfig->isSetFlag($path . '_enabled', $scope, $scopeCode);

            $hours[$day] = $enabled && $open !== '' && $close !== '' ? $open . '-' . $close : '';
        }

        return $hours;
    }

    /**
     * Closing days repeated every year, as "MM-DD".
     *
     * @return string[]
     */
    public function getHolidays($scope = ScopeInterface::SCOPE_STORE, $scopeCode = null): array
    {
        $value = (string) $this->scopeConfig->getValue(self::XML_HOLIDAYS, $scope, $scopeCode);
        $dates = array_filter(array_map('trim', explode("\n", $value)), static function (string $date): bool {
            return (bool) preg_match('/^\d{2}-\d{2}$/', $date);
        });

        return array_values(array_unique($dates));
    }
}
