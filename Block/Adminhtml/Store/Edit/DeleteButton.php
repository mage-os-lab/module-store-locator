<?php

declare(strict_types=1);

namespace MageOS\StoreLocator\Block\Adminhtml\Store\Edit;

use Magento\Framework\View\Element\UiComponent\Control\ButtonProviderInterface;

class DeleteButton extends GenericButton implements ButtonProviderInterface
{
    public function getButtonData(): array
    {
        if (!$this->getStoreId()) {
            return [];
        }

        return [
            'label' => __('Delete Store'),
            'class' => 'delete',
            'on_click' => sprintf(
                "deleteConfirm('%s', '%s')",
                __('Are you sure you want to delete this store?'),
                $this->getUrl('*/*/delete', ['store_id' => $this->getStoreId()])
            ),
            'sort_order' => 20,
        ];
    }
}
