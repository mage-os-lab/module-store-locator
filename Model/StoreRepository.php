<?php

declare(strict_types=1);

namespace MageOS\StoreLocator\Model;

use Magento\Framework\Api\SearchCriteria\CollectionProcessorInterface;
use Magento\Framework\Api\SearchCriteriaInterface;
use Magento\Framework\Exception\CouldNotDeleteException;
use Magento\Framework\Exception\CouldNotSaveException;
use Magento\Framework\Exception\NoSuchEntityException;
use MageOS\StoreLocator\Api\Data\StoreInterface;
use MageOS\StoreLocator\Api\Data\StoreSearchResultsInterface;
use MageOS\StoreLocator\Api\Data\StoreSearchResultsInterfaceFactory;
use MageOS\StoreLocator\Api\StoreRepositoryInterface;
use MageOS\StoreLocator\Model\ResourceModel\Store as StoreResource;
use MageOS\StoreLocator\Model\ResourceModel\Store\CollectionFactory;

class StoreRepository implements StoreRepositoryInterface
{
    public function __construct(
        private readonly StoreResource $resource,
        private readonly StoreFactory $storeFactory,
        private readonly CollectionFactory $collectionFactory,
        private readonly StoreSearchResultsInterfaceFactory $searchResultsFactory,
        private readonly CollectionProcessorInterface $collectionProcessor
    ) {
    }

    public function save(StoreInterface $store): StoreInterface
    {
        try {
            $this->resource->save($store);
        } catch (\Exception $e) {
            throw new CouldNotSaveException(__('Could not save the store: %1', $e->getMessage()), $e);
        }

        return $store;
    }

    public function getById(int $storeId): StoreInterface
    {
        $store = $this->storeFactory->create();
        $this->resource->load($store, $storeId);

        if (!$store->getId()) {
            throw new NoSuchEntityException(__('Store with id "%1" does not exist.', $storeId));
        }

        return $store;
    }

    public function getList(SearchCriteriaInterface $searchCriteria): StoreSearchResultsInterface
    {
        $collection = $this->collectionFactory->create();
        $this->collectionProcessor->process($searchCriteria, $collection);

        /** @var StoreSearchResultsInterface $searchResults */
        $searchResults = $this->searchResultsFactory->create();
        $searchResults->setSearchCriteria($searchCriteria);
        $searchResults->setItems($collection->getItems());
        $searchResults->setTotalCount($collection->getSize());

        return $searchResults;
    }

    public function delete(StoreInterface $store): bool
    {
        try {
            $this->resource->delete($store);
        } catch (\Exception $e) {
            throw new CouldNotDeleteException(__('Could not delete the store: %1', $e->getMessage()), $e);
        }

        return true;
    }

    public function deleteById(int $storeId): bool
    {
        return $this->delete($this->getById($storeId));
    }
}
