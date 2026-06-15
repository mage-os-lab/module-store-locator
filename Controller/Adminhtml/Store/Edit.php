<?php

declare(strict_types=1);

namespace MageOS\StoreLocator\Controller\Adminhtml\Store;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\Controller\ResultInterface;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\View\Result\Page;
use Magento\Framework\View\Result\PageFactory;
use MageOS\StoreLocator\Api\StoreRepositoryInterface;

class Edit extends Action implements HttpGetActionInterface
{
    public const ADMIN_RESOURCE = 'MageOS_StoreLocator::store';

    public function __construct(
        Context $context,
        private readonly PageFactory $resultPageFactory,
        private readonly StoreRepositoryInterface $storeRepository
    ) {
        parent::__construct($context);
    }

    public function execute(): ResultInterface
    {
        $storeId = (int) $this->getRequest()->getParam('store_id');

        if ($storeId) {
            try {
                $store = $this->storeRepository->getById($storeId);
            } catch (NoSuchEntityException $e) {
                $this->messageManager->addErrorMessage(__('This store no longer exists.'));
                $resultRedirect = $this->resultRedirectFactory->create();
                return $resultRedirect->setPath('*/*/');
            }
        }

        /** @var Page $resultPage */
        $resultPage = $this->resultPageFactory->create();
        $resultPage->setActiveMenu('MageOS_StoreLocator::store');
        $resultPage->getConfig()->getTitle()->prepend(
            $storeId ? ($store->getName() ?: __('Edit Store')) : __('New Store')
        );

        return $resultPage;
    }
}
