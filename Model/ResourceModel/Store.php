<?php

declare(strict_types=1);

namespace MageOS\StoreLocator\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class Store extends AbstractDb
{
    protected function _construct(): void
    {
        $this->_init('mageos_storelocator_store', 'store_id');
    }
}
