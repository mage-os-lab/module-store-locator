<?php

declare(strict_types=1);

namespace MageOS\StoreLocator\Api\Data;

use Magento\Framework\Api\SearchResultsInterface;

interface StoreSearchResultsInterface extends SearchResultsInterface
{
    /**
     * @return \MageOS\StoreLocator\Api\Data\StoreInterface[]
     */
    public function getItems();

    /**
     * @param \MageOS\StoreLocator\Api\Data\StoreInterface[] $items
     * @return $this
     */
    public function setItems(array $items);
}
