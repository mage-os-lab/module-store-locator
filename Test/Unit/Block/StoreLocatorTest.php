<?php

declare(strict_types=1);

namespace MageOS\StoreLocator\Test\Unit\Block;

use Magento\Framework\Serialize\Serializer\Json;
use MageOS\StoreLocator\Block\StoreLocator;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

class StoreLocatorTest extends TestCase
{
    private StoreLocator $block;

    protected function setUp(): void
    {
        // Build the block without invoking the (Context-heavy) constructor and
        // inject a real, dependency-free JSON serializer for the private helpers.
        $reflection = new ReflectionClass(StoreLocator::class);
        $this->block = $reflection->newInstanceWithoutConstructor();

        $json = $reflection->getProperty('json');
        $json->setValue($this->block, new Json());
    }

    /**
     * @dataProvider visibilityProvider
     */
    public function testIsVisibleInStoreView(?string $storeViews, int $currentStoreId, bool $expected): void
    {
        self::assertSame($expected, $this->invoke('isVisibleInStoreView', [$storeViews, $currentStoreId]));
    }

    public static function visibilityProvider(): array
    {
        return [
            'no restriction shows everywhere' => [null, 3, true],
            'empty string shows everywhere' => ['', 3, true],
            'zero means all store views' => ['0', 5, true],
            'matching store id is visible' => ['1,3,5', 3, true],
            'non matching store id is hidden' => ['1,2,4', 3, false],
            'whitespace is tolerated' => [' 3 , 4 ', 3, true],
        ];
    }

    public function testDecodeHoursReturnsArrayForValidJson(): void
    {
        $hours = ['monday' => '09:00-18:00', 'sunday' => ''];
        self::assertSame($hours, $this->invoke('decodeHours', [json_encode($hours)]));
    }

    public function testDecodeHoursReturnsEmptyArrayForEmptyString(): void
    {
        self::assertSame([], $this->invoke('decodeHours', ['']));
    }

    public function testDecodeHoursReturnsEmptyArrayForInvalidJson(): void
    {
        self::assertSame([], $this->invoke('decodeHours', ['{not-json']));
    }

    public function testResolveHoursKeepsStoreHours(): void
    {
        $hours = ['monday' => '10:00-19:00', 'sunday' => ''];
        $defaults = ['monday' => '09:00-18:00', 'sunday' => ''];

        self::assertSame($hours, $this->invoke('resolveHours', [$hours, $defaults]));
    }

    public function testResolveHoursFallsBackToDefaultsWhenStoreHasNoHours(): void
    {
        $defaults = ['monday' => '09:00-18:00', 'sunday' => ''];

        self::assertSame($defaults, $this->invoke('resolveHours', [[], $defaults]));
        self::assertSame($defaults, $this->invoke('resolveHours', [['monday' => ' ', 'sunday' => ''], $defaults]));
    }

    /**
     * @param array<int, mixed> $args
     */
    private function invoke(string $method, array $args): mixed
    {
        $ref = new \ReflectionMethod(StoreLocator::class, $method);

        return $ref->invokeArgs($this->block, $args);
    }
}