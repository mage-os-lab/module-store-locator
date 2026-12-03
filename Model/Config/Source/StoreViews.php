<?php

declare(strict_types=1);

namespace MageOS\StoreLocator\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;
use Magento\Store\Model\System\Store as SystemStore;

class StoreViews implements OptionSourceInterface
{
    public function __construct(
        private readonly SystemStore $systemStore
    ) {
    }

    public function toOptionArray(): array
    {
        // The second argument already prepends the "All Store Views" option (value 0).
        return $this->systemStore->getStoreValuesForForm(false, true);
    }
}
