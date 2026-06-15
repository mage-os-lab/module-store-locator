<?php

declare(strict_types=1);

namespace MageOS\StoreLocator\Test\Unit\Model\Config\Backend;

use Magento\Framework\Exception\ValidatorException;
use MageOS\StoreLocator\Model\Config\Backend\Holidays;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

class HolidaysTest extends TestCase
{
    private Holidays $model;

    protected function setUp(): void
    {
        // beforeSave() validates before delegating to parent::beforeSave(), so the
        // invalid-input paths can be exercised without the heavy Value constructor.
        $this->model = (new ReflectionClass(Holidays::class))->newInstanceWithoutConstructor();
    }

    /**
     * @dataProvider invalidProvider
     */
    public function testBeforeSaveRejectsInvalidDates(string $value): void
    {
        $this->model->setData('value', $value);

        $this->expectException(ValidatorException::class);
        $this->model->beforeSave();
    }

    public static function invalidProvider(): array
    {
        return [
            'wrong separator' => ['12/25'],
            'single digits' => ['1-5'],
            'month out of range' => ['13-01'],
            'day out of range' => ['01-40'],
            'free text' => ['Christmas'],
            'one bad line among good ones' => ["12-25\n31-31"],
        ];
    }
}