<?php

declare(strict_types=1);

namespace MageOS\StoreLocator\Api;

use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;
use MageOS\StoreLocator\Api\Data\StoreInterface;
use MageOS\StoreLocator\Api\Data\StoreSearchResultsInterface;

interface StoreRepositoryInterface
{
    /**
     * Save a store.
     *
     * @param \MageOS\StoreLocator\Api\Data\StoreInterface $store
     * @return \MageOS\StoreLocator\Api\Data\StoreInterface
     * @throws CouldNotSaveException
     */
    public function save(StoreInterface $store): StoreInterface;

    /**
     * Load a store by id.
     *
     * @param int $storeId
     * @return \MageOS\StoreLocator\Api\Data\StoreInterface
     * @throws NoSuchEntityException
     */
    public function getById(int $storeId): StoreInterface;

    /**
     * Retrieve stores matching the given search criteria.
     *
     * @param \Magento\Framework\Api\SearchCriteriaInterface $searchCriteria
     * @return \MageOS\StoreLocator\Api\Data\StoreSearchResultsInterface
     */
    public function getList(SearchCriteriaInterface $searchCriteria): StoreSearchResultsInterface;

    /**
     * Delete a store.
     *
     * @param \MageOS\StoreLocator\Api\Data\StoreInterface $store
     * @return bool
     * @throws CouldNotDeleteException
     */
    public function delete(StoreInterface $store): bool;

    /**
     * Delete a store by id.
     *
     * @param int $storeId
     * @return bool
     * @throws CouldNotDeleteException
     * @throws NoSuchEntityException
     */
    public function deleteById(int $storeId): bool;
}