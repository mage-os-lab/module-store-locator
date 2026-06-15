<?php

declare(strict_types=1);

namespace MageOS\StoreLocator\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

class MapProvider implements OptionSourceInterface
{
    public function toOptionArray(): array
    {
        return [
            ['value' => 'googlemaps', 'label' => __('Google Maps')],
            ['value' => 'openmaps',   'label' => __('OpenStreetMap')],
        ];
    }
}
