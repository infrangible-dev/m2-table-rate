<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\TableRate\Test\Unit\Model\Config\Source;

use Infrangible\TableRate\Model\Config\Source\CountryAny;
use Magento\Directory\Model\Config\Source\Country;
use PHPUnit\Framework\TestCase;

/**
 * Tests the options of the countries.
 */
class CountryAnyTest extends TestCase
{
    /**
     * "Any" comes first and has the value of the table.
     *
     * @return void
     */
    public function testAnyIsFirst(): void
    {
        $country = $this->createStub(Country::class);
        $country->method('toOptionArray')->willReturn([['value' => 'DE', 'label' => 'Germany']]);

        $source = new CountryAny($country);

        $this->assertSame(
            [['value' => '0', 'label' => 'Any'], ['value' => 'DE', 'label' => 'Germany']],
            $source->toOptionArray()
        );
        $this->assertSame([0 => 'Any', 'DE' => 'Germany'], $source->toOptions());
    }
}
