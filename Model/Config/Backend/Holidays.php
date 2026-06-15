<?php

declare(strict_types=1);

namespace MageOS\StoreLocator\Model\Config\Backend;

use Magento\Framework\App\Config\Value;
use Magento\Framework\Exception\ValidatorException;

class Holidays extends Value
{
    public function beforeSave(): self
    {
        $value = $this->getValue();

        if (empty(trim((string) $value)))
            return parent::beforeSave();

        $lines = array_filter(array_map('trim', explode("\n", (string) $value)));

        foreach ($lines as $line) {
            if (!preg_match('/^\d{2}-\d{2}$/', $line))
                throw new ValidatorException(__('Invalid holiday format "%1". Use MM-DD (e.g. 12-25).', $line));

            [$month, $day] = explode('-', $line);
            if ((int)$month < 1 || (int)$month > 12 || (int)$day < 1 || (int)$day > 31)
                throw new ValidatorException(__('Invalid date "%1" in holidays.', $line));
        }

        $this->setValue(implode("\n", $lines));

        return parent::beforeSave();
    }
}
