<?php

declare(strict_types=1);

namespace MageOS\StoreLocator\Test\Unit\Model;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Encryption\EncryptorInterface;
use Magento\Store\Model\ScopeInterface;
use MageOS\StoreLocator\Model\Config;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

class ConfigTest extends TestCase
{
    private ScopeConfigInterface&MockObject $scopeConfig;
    private EncryptorInterface&MockObject $encryptor;
    private Config $config;

    protected function setUp(): void
    {
        $this->scopeConfig = $this->createMock(ScopeConfigInterface::class);
        $this->encryptor = $this->createMock(EncryptorInterface::class);
        $this->config = new Config($this->scopeConfig, $this->encryptor);
    }

    public function testGetRouteFallsBackToDefaultWhenEmpty(): void
    {
        $this->scopeConfig->method('getValue')->with(Config::XML_ROUTE, ScopeInterface::SCOPE_STORE, null)
            ->willReturn('');

        self::assertSame(Config::DEFAULT_ROUTE, $this->config->getRoute());
    }

    public function testGetRouteTrimsSlashes(): void
    {
        $this->scopeConfig->method('getValue')->willReturn('/stores/');

        self::assertSame('stores', $this->config->getRoute());
    }

    public function testGetProviderDefaultsToGoogle(): void
    {
        $this->scopeConfig->method('getValue')->willReturn('');

        self::assertSame(Config::PROVIDER_GOOGLE, $this->config->getProvider());
    }

    public function testGetDefaultZoomFallsBackTo12(): void
    {
        $this->scopeConfig->method('getValue')->willReturn('0');

        self::assertSame(12, $this->config->getDefaultZoom());
    }

    public function testGetSearchRadiusFallsBackTo50(): void
    {
        $this->scopeConfig->method('getValue')->willReturn('0');

        self::assertSame(50.0, $this->config->getSearchRadius());
    }

    public function testGetDistanceUnitDefaultsToKm(): void
    {
        $this->scopeConfig->method('getValue')->willReturn('');

        self::assertSame('km', $this->config->getDistanceUnit());
    }

    public function testGetGoogleApiKeyReturnsEmptyWhenNotSet(): void
    {
        $this->scopeConfig->method('getValue')->willReturn('');
        $this->encryptor->expects(self::never())->method('decrypt');

        self::assertSame('', $this->config->getGoogleApiKey());
    }

    public function testGetGoogleApiKeyDecryptsStoredValue(): void
    {
        $this->scopeConfig->method('getValue')->willReturn('encrypted-value');
        $this->encryptor->method('decrypt')->with('encrypted-value')->willReturn('plain-key');

        self::assertSame('plain-key', $this->config->getGoogleApiKey());
    }

    public function testIsEnabledDelegatesToScopeConfigFlag(): void
    {
        $this->scopeConfig->method('isSetFlag')->with(Config::XML_ENABLED, ScopeInterface::SCOPE_STORE, null)
            ->willReturn(true);

        self::assertTrue($this->config->isEnabled());
    }
}