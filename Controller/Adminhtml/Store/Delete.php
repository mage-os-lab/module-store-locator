<?php

declare(strict_types=1);

namespace MageOS\StoreLocator\Controller\Adminhtml\Store;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\Controller\Result\Redirect;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\Exception\NoSuchEntityException;
use MageOS\StoreLocator\Api\StoreRepositoryInterface;

class Delete extends Action implements HttpGetActionInterface
{
    public const ADMIN_RESOURCE = 'MageOS_StoreLocator::store';

    public function __construct(
        Context $context,
        private readonly StoreRepositoryInterface $storeRepository
    ) {
        parent::__construct($context);
    }

    public function execute(): ResultInterface
    {
        /** @var Redirect $resultRedirect */
        $resultRedirect = $this->resultRedirectFactory->create();
        $storeId = (int) $this->getRequest()->getParam('store_id');

        if (!$storeId) {
            $this->messageManager->addErrorMessage(__('We can\'t find a store to delete.'));
            return $resultRedirect->setPath('*/*/');
        }

        try {
            $this->storeRepository->deleteById($storeId);
            $this->messageManager->addSuccessMessage(__('The store has been deleted.'));
        } catch (NoSuchEntityException $e) {
            $this->messageManager->addErrorMessage(__('This store no longer exists.'));
        } catch (\Exception $e) {
            $this->messageManager->addExceptionMessage($e, __('Something went wrong while deleting the store.'));
        }

        return $resultRedirect->setPath('*/*/');
    }
}
