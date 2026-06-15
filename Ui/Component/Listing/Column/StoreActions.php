<?php

declare(strict_types=1);

namespace MageOS\StoreLocator\Ui\Component\Listing\Column;

use Magento\Framework\UrlInterface;
use Magento\Framework\View\Element\UiComponent\ContextInterface;
use Magento\Framework\View\Element\UiComponentFactory;
use Magento\Ui\Component\Listing\Columns\Column;

class StoreActions extends Column
{
    private const URL_PATH_EDIT = 'storelocator/store/edit';
    private const URL_PATH_DELETE = 'storelocator/store/delete';

    public function __construct(
        ContextInterface $context,
        UiComponentFactory $uiComponentFactory,
        private readonly UrlInterface $urlBuilder,
        array $components = [],
        array $data = []
    ) {
        parent::__construct($context, $uiComponentFactory, $components, $data);
    }

    public function prepareDataSource(array $dataSource): array
    {
        if (!isset($dataSource['data']['items'])) {
            return $dataSource;
        }

        $name = $this->getData('name');

        foreach ($dataSource['data']['items'] as &$item) {
            if (empty($item['store_id'])) {
                continue;
            }

            $item[$name]['edit'] = [
                'href' => $this->urlBuilder->getUrl(self::URL_PATH_EDIT, ['store_id' => $item['store_id']]),
                'label' => __('Edit'),
            ];
            $item[$name]['delete'] = [
                'href' => $this->urlBuilder->getUrl(self::URL_PATH_DELETE, ['store_id' => $item['store_id']]),
                'label' => __('Delete'),
                'confirm' => [
                    'title' => __('Delete "%1"', $item['name'] ?? ''),
                    'message' => __('Are you sure you want to delete this store?'),
                ],
                'post' => true,
            ];
        }

        return $dataSource;
    }
}
