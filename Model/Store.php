<?php

declare(strict_types=1);

namespace MageOS\StoreLocator\Model;

use Magento\Framework\Model\AbstractModel;
use MageOS\StoreLocator\Api\Data\StoreInterface;
use MageOS\StoreLocator\Model\ResourceModel\Store as StoreResource;

class Store extends AbstractModel implements StoreInterface
{
    protected function _construct(): void
    {
        $this->_init(StoreResource::class);
    }

    public function getName(): ?string
    {
        $value = $this->getData(self::NAME);
        return $value === null ? null : (string) $value;
    }

    public function setName(?string $name): StoreInterface
    {
        return $this->setData(self::NAME, $name);
    }

    public function getStatus(): int
    {
        return (int) $this->getData(self::STATUS);
    }

    public function setStatus(int $status): StoreInterface
    {
        return $this->setData(self::STATUS, $status);
    }

    public function getPosition(): int
    {
        return (int) $this->getData(self::POSITION);
    }

    public function setPosition(int $position): StoreInterface
    {
        return $this->setData(self::POSITION, $position);
    }

    public function getStreet(): ?string
    {
        $value = $this->getData(self::STREET);
        return $value === null ? null : (string) $value;
    }

    public function setStreet(?string $street): StoreInterface
    {
        return $this->setData(self::STREET, $street);
    }

    public function getCity(): ?string
    {
        $value = $this->getData(self::CITY);
        return $value === null ? null : (string) $value;
    }

    public function setCity(?string $city): StoreInterface
    {
        return $this->setData(self::CITY, $city);
    }

    public function getPostcode(): ?string
    {
        $value = $this->getData(self::POSTCODE);
        return $value === null ? null : (string) $value;
    }

    public function setPostcode(?string $postcode): StoreInterface
    {
        return $this->setData(self::POSTCODE, $postcode);
    }

    public function getRegion(): ?string
    {
        $value = $this->getData(self::REGION);
        return $value === null ? null : (string) $value;
    }

    public function setRegion(?string $region): StoreInterface
    {
        return $this->setData(self::REGION, $region);
    }

    public function getCountryId(): ?string
    {
        $value = $this->getData(self::COUNTRY_ID);
        return $value === null ? null : (string) $value;
    }

    public function setCountryId(?string $countryId): StoreInterface
    {
        return $this->setData(self::COUNTRY_ID, $countryId);
    }

    public function getLatitude(): ?float
    {
        $value = $this->getData(self::LATITUDE);
        return ($value === null || $value === '') ? null : (float) $value;
    }

    public function setLatitude(?float $latitude): StoreInterface
    {
        return $this->setData(self::LATITUDE, $latitude);
    }

    public function getLongitude(): ?float
    {
        $value = $this->getData(self::LONGITUDE);
        return ($value === null || $value === '') ? null : (float) $value;
    }

    public function setLongitude(?float $longitude): StoreInterface
    {
        return $this->setData(self::LONGITUDE, $longitude);
    }

    public function getPhone(): ?string
    {
        $value = $this->getData(self::PHONE);
        return $value === null ? null : (string) $value;
    }

    public function setPhone(?string $phone): StoreInterface
    {
        return $this->setData(self::PHONE, $phone);
    }

    public function getEmail(): ?string
    {
        $value = $this->getData(self::EMAIL);
        return $value === null ? null : (string) $value;
    }

    public function setEmail(?string $email): StoreInterface
    {
        return $this->setData(self::EMAIL, $email);
    }

    public function getWebsite(): ?string
    {
        $value = $this->getData(self::WEBSITE);
        return $value === null ? null : (string) $value;
    }

    public function setWebsite(?string $website): StoreInterface
    {
        return $this->setData(self::WEBSITE, $website);
    }

    public function getDescription(): ?string
    {
        $value = $this->getData(self::DESCRIPTION);
        return $value === null ? null : (string) $value;
    }

    public function setDescription(?string $description): StoreInterface
    {
        return $this->setData(self::DESCRIPTION, $description);
    }

    public function getOpeningHours(): ?string
    {
        $value = $this->getData(self::OPENING_HOURS);
        return $value === null ? null : (string) $value;
    }

    public function setOpeningHours(?string $openingHours): StoreInterface
    {
        return $this->setData(self::OPENING_HOURS, $openingHours);
    }

    public function getStoreViews(): ?string
    {
        $value = $this->getData(self::STORE_VIEWS);
        return $value === null ? null : (string) $value;
    }

    public function setStoreViews(?string $storeViews): StoreInterface
    {
        return $this->setData(self::STORE_VIEWS, $storeViews);
    }

    public function getCreatedAt(): ?string
    {
        $value = $this->getData(self::CREATED_AT);
        return $value === null ? null : (string) $value;
    }

    public function getUpdatedAt(): ?string
    {
        $value = $this->getData(self::UPDATED_AT);
        return $value === null ? null : (string) $value;
    }
}
