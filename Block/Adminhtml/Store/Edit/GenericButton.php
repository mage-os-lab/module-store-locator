<?php

declare(strict_types=1);

namespace MageOS\StoreLocator\Block\Adminhtml\Store\Edit;

use Magento\Backend\Block\Widget\Context;

class GenericButton
{
    public function __construct(
        protected readonly Context $context
    ) {
    }

    public function getStoreId(): ?int
    {
        $id = (int) $this->context->getRequest()->getParam('store_id');

        return $id ?: null;
    }

    public function getUrl(string $route = '', array $params = []): string
    {
        return $this->context->getUrlBuilder()->getUrl($route, $params);
    }
}
