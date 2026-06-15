<?php

declare(strict_types=1);

namespace MageOS\StoreLocator\Model\ResourceModel\Store;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;
use MageOS\StoreLocator\Model\Store as StoreModel;
use MageOS\StoreLocator\Model\ResourceModel\Store as StoreResource;

class Collection extends AbstractCollection
{
    protected $_idFieldName = 'store_id';

    protected function _construct(): void
    {
        $this->_init(StoreModel::class, StoreResource::class);
    }
}
