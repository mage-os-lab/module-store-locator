<?php

declare(strict_types=1);

namespace MageOS\StoreLocator\Controller\Adminhtml\Store;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Action\HttpPostActionInterface;
use Magento\Framework\App\Request\DataPersistorInterface;
use Magento\Framework\Controller\Result\Redirect;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Serialize\Serializer\Json;
use MageOS\StoreLocator\Api\Data\StoreInterface;
use MageOS\StoreLocator\Api\Data\StoreInterfaceFactory;
use MageOS\StoreLocator\Api\StoreRepositoryInterface;

class Save extends Action implements HttpPostActionInterface
{
    public const ADMIN_RESOURCE = 'MageOS_StoreLocator::store';

    public function __construct(
        Context $context,
        private readonly StoreRepositoryInterface $storeRepository,
        private readonly StoreInterfaceFactory $storeFactory,
        private readonly Json $json,
        private readonly DataPersistorInterface $dataPersistor
    ) {
        parent::__construct($context);
    }

    public function execute(): ResultInterface
    {
        /** @var Redirect $resultRedirect */
        $resultRedirect = $this->resultRedirectFactory->create();
        $data = $this->getRequest()->getPostValue();

        if (!$data) {
            return $resultRedirect->setPath('*/*/');
        }

        $storeId = isset($data['store_id']) ? (int) $data['store_id'] : 0;

        try {
            if ($storeId) {
                $store = $this->storeRepository->getById($storeId);
            } else {
                /** @var StoreInterface $store */
                $store = $this->storeFactory->create();
                unset($data['store_id']);
            }

            $data = $this->prepareData($data);
            $store->addData($data);
            $this->storeRepository->save($store);

            $this->messageManager->addSuccessMessage(__('The store has been saved.'));
            $this->dataPersistor->clear('storelocator_store');

            if ($this->getRequest()->getParam('back')) {
                return $resultRedirect->setPath('*/*/edit', ['store_id' => $store->getId()]);
            }

            return $resultRedirect->setPath('*/*/');
        } catch (NoSuchEntityException $e) {
            $this->messageManager->addErrorMessage(__('This store no longer exists.'));
            return $resultRedirect->setPath('*/*/');
        } catch (LocalizedException $e) {
            $this->messageManager->addErrorMessage($e->getMessage());
        } catch (\Exception $e) {
            $this->messageManager->addExceptionMessage($e, __('Something went wrong while saving the store.'));
        }

        $this->dataPersistor->set('storelocator_store', $data);

        return $resultRedirect->setPath('*/*/edit', ['store_id' => $storeId]);
    }

    /**
     * Normalize form data: encode per-day opening hours into a single JSON column.
     */
    private function prepareData(array $data): array
    {
        if (isset($data['hours']) && is_array($data['hours'])) {
            $data[StoreInterface::OPENING_HOURS] = $this->json->serialize($data['hours']);
        }
        unset($data['hours']);

        foreach ([StoreInterface::LATITUDE, StoreInterface::LONGITUDE] as $coord) {
            if (isset($data[$coord]) && $data[$coord] === '') {
                $data[$coord] = null;
            }
        }

        if (isset($data[StoreInterface::STORE_VIEWS]) && is_array($data[StoreInterface::STORE_VIEWS])) {
            $data[StoreInterface::STORE_VIEWS] = implode(',', array_filter($data[StoreInterface::STORE_VIEWS], 'strlen'));
        }

        return $data;
    }
}
