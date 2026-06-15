<?php

declare(strict_types=1);

namespace MageOS\StoreLocator\Test\Unit\Controller;

use Magento\Framework\App\ActionFactory;
use Magento\Framework\App\ActionInterface;
use Magento\Framework\App\Request\Http;
use MageOS\StoreLocator\Controller\Router;
use MageOS\StoreLocator\Model\Config;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class RouterTest extends TestCase
{
    private ActionFactory&MockObject $actionFactory;
    private Config&MockObject $config;
    private Http&MockObject $request;
    private Router $router;

    protected function setUp(): void
    {
        $this->actionFactory = $this->createMock(ActionFactory::class);
        $this->config = $this->createMock(Config::class);
        $this->request = $this->createMock(Http::class);
        $this->router = new Router($this->actionFactory, $this->config);
    }

    public function testReturnsNullWhenModuleDisabled(): void
    {
        $this->config->method('isEnabled')->willReturn(false);
        $this->actionFactory->expects(self::never())->method('create');

        self::assertNull($this->router->match($this->request));
    }

    public function testReturnsNullForDefaultRoute(): void
    {
        $this->config->method('isEnabled')->willReturn(true);
        $this->config->method('getRoute')->willReturn(Config::DEFAULT_ROUTE);
        $this->request->method('getPathInfo')->willReturn('/storelocator');

        self::assertNull($this->router->match($this->request));
    }

    public function testReturnsNullWhenIdentifierDoesNotMatchRoute(): void
    {
        $this->config->method('isEnabled')->willReturn(true);
        $this->config->method('getRoute')->willReturn('stores');
        $this->request->method('getPathInfo')->willReturn('/something-else');

        self::assertNull($this->router->match($this->request));
    }

    public function testForwardsWhenIdentifierMatchesCustomRoute(): void
    {
        $this->config->method('isEnabled')->willReturn(true);
        $this->config->method('getRoute')->willReturn('stores');
        $this->request->method('getPathInfo')->willReturn('/stores');

        $this->request->expects(self::once())->method('setModuleName')->with('storelocator')->willReturnSelf();
        $this->request->expects(self::once())->method('setControllerName')->with('index')->willReturnSelf();
        $this->request->expects(self::once())->method('setActionName')->with('index')->willReturnSelf();

        $action = $this->createMock(ActionInterface::class);
        $this->actionFactory->expects(self::once())->method('create')->willReturn($action);

        self::assertSame($action, $this->router->match($this->request));
    }
}