<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\TableRate\Model\Config\Source;

use Magento\Directory\Model\Config\Source\Country;
use Magento\Framework\Data\OptionSourceInterface;

/**
 * The countries with the option "Any", which has the value 0 in the table.
 */
class CountryAny implements OptionSourceInterface
{
    /** Value of the option "Any". */
    public const ANY = '0';

    /**
     * @param Country $country
     */
    public function __construct(protected Country $country)
    {
    }

    /**
     * Returns the countries for a select field.
     *
     * @return array
     * @phpstan-return array<int, array{value: string, label: string}>
     */
    public function toOptionArray(): array
    {
        $options = [['value' => self::ANY, 'label' => (string)__('Any')]];

        foreach ($this->country->toOptionArray(true) as $option) {
            $options[] = ['value' => (string)$option['value'], 'label' => (string)$option['label']];
        }

        return $options;
    }

    /**
     * Returns the countries as value => label.
     *
     * @return array
     * @phpstan-return array<int|string, string>
     */
    public function toOptions(): array
    {
        return array_column($this->toOptionArray(), 'label', 'value');
    }
}
