<?php

declare(strict_types=1);

namespace MageOS\StoreLocator\Api\Data;

interface StoreInterface
{
    public const STORE_ID = 'store_id';
    public const NAME = 'name';
    public const STATUS = 'status';
    public const POSITION = 'position';
    public const STREET = 'street';
    public const CITY = 'city';
    public const POSTCODE = 'postcode';
    public const REGION = 'region';
    public const COUNTRY_ID = 'country_id';
    public const LATITUDE = 'latitude';
    public const LONGITUDE = 'longitude';
    public const PHONE = 'phone';
    public const EMAIL = 'email';
    public const WEBSITE = 'website';
    public const DESCRIPTION = 'description';
    public const OPENING_HOURS = 'opening_hours';
    public const STORE_VIEWS = 'store_views';
    public const CREATED_AT = 'created_at';
    public const UPDATED_AT = 'updated_at';

    /**
     * @return int|null
     */
    public function getId();

    /**
     * @param int|null $id
     * @return $this
     */
    public function setId($id);

    /**
     * @return string|null
     */
    public function getName(): ?string;

    /**
     * @param string|null $name
     * @return $this
     */
    public function setName(?string $name): self;

    /**
     * @return int
     */
    public function getStatus(): int;

    /**
     * @param int $status
     * @return $this
     */
    public function setStatus(int $status): self;

    /**
     * @return int
     */
    public function getPosition(): int;

    /**
     * @param int $position
     * @return $this
     */
    public function setPosition(int $position): self;

    /**
     * @return string|null
     */
    public function getStreet(): ?string;

    /**
     * @param string|null $street
     * @return $this
     */
    public function setStreet(?string $street): self;

    /**
     * @return string|null
     */
    public function getCity(): ?string;

    /**
     * @param string|null $city
     * @return $this
     */
    public function setCity(?string $city): self;

    /**
     * @return string|null
     */
    public function getPostcode(): ?string;

    /**
     * @param string|null $postcode
     * @return $this
     */
    public function setPostcode(?string $postcode): self;

    /**
     * @return string|null
     */
    public function getRegion(): ?string;

    /**
     * @param string|null $region
     * @return $this
     */
    public function setRegion(?string $region): self;

    /**
     * @return string|null
     */
    public function getCountryId(): ?string;

    /**
     * @param string|null $countryId
     * @return $this
     */
    public function setCountryId(?string $countryId): self;

    /**
     * @return float|null
     */
    public function getLatitude(): ?float;

    /**
     * @param float|null $latitude
     * @return $this
     */
    public function setLatitude(?float $latitude): self;

    /**
     * @return float|null
     */
    public function getLongitude(): ?float;

    /**
     * @param float|null $longitude
     * @return $this
     */
    public function setLongitude(?float $longitude): self;

    /**
     * @return string|null
     */
    public function getPhone(): ?string;

    /**
     * @param string|null $phone
     * @return $this
     */
    public function setPhone(?string $phone): self;

    /**
     * @return string|null
     */
    public function getEmail(): ?string;

    /**
     * @param string|null $email
     * @return $this
     */
    public function setEmail(?string $email): self;

    /**
     * @return string|null
     */
    public function getWebsite(): ?string;

    /**
     * @param string|null $website
     * @return $this
     */
    public function setWebsite(?string $website): self;

    /**
     * @return string|null
     */
    public function getDescription(): ?string;

    /**
     * @param string|null $description
     * @return $this
     */
    public function setDescription(?string $description): self;

    /**
     * @return string|null
     */
    public function getOpeningHours(): ?string;

    /**
     * @param string|null $openingHours
     * @return $this
     */
    public function setOpeningHours(?string $openingHours): self;

    /**
     * @return string|null
     */
    public function getStoreViews(): ?string;

    /**
     * @param string|null $storeViews
     * @return $this
     */
    public function setStoreViews(?string $storeViews): self;

    /**
     * @return string|null
     */
    public function getCreatedAt(): ?string;

    /**
     * @return string|null
     */
    public function getUpdatedAt(): ?string;
}