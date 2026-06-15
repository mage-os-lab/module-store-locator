<?php

declare(strict_types=1);

namespace MageOS\StoreLocator\Controller;

use Magento\Framework\App\ActionFactory;
use Magento\Framework\App\ActionInterface;
use Magento\Framework\App\Action\Forward;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\App\RouterInterface;
use MageOS\StoreLocator\Model\Config;

/**
 * Matches the admin-configured Store Locator route and forwards it to the
 * storelocator/index/index controller, so the page URL is configurable.
 */
class Router implements RouterInterface
{
    public function __construct(
        private readonly ActionFactory $actionFactory,
        private readonly Config $config
    ) {
    }

    public function match(RequestInterface $request): ?ActionInterface
    {
        if (!$this->config->isEnabled()) {
            return null;
        }

        $identifier = trim($request->getPathInfo(), '/');
        $route = $this->config->getRoute();

        // Default frontName already handled by etc/frontend/routes.xml.
        if ($identifier === '' || $route === Config::DEFAULT_ROUTE) {
            return null;
        }

        if ($identifier !== $route) {
            return null;
        }

        $request->setModuleName('storelocator')
            ->setControllerName('index')
            ->setActionName('index')
            ->setAlias(\Magento\Framework\Url::REWRITE_REQUEST_PATH_ALIAS, $identifier);

        return $this->actionFactory->create(Forward::class);
    }
}
