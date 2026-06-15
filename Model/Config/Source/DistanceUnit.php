<?php

declare(strict_types=1);

namespace MageOS\StoreLocator\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

class DistanceUnit implements OptionSourceInterface
{
    public function toOptionArray(): array
    {
        return [
            ['value' => 'km', 'label' => __('Kilometers')],
            ['value' => 'mi', 'label' => __('Miles')],
        ];
    }
}
