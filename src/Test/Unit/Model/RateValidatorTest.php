<?php /** @noinspection PhpDeprecationInspection The constructor of Magento's models needs the registry. */

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\TableRate\Test\Unit\Model;

use FeWeDev\Base\Variables;
use Infrangible\TableRate\Model\Config\Source\CountryAny;
use Infrangible\TableRate\Model\Config\Source\TableRate as ConditionSource;
use Infrangible\TableRate\Model\RateValidator;
use Infrangible\TableRate\Model\ResourceModel\TableRate as TableRateResource;
use Infrangible\TableRate\Model\ResourceModel\TableRate\Collection;
use Infrangible\TableRate\Model\ResourceModel\TableRate\CollectionFactory;
use Infrangible\TableRate\Model\TableRate;
use Magento\Directory\Model\ResourceModel\Region\Collection as RegionCollection;
use Magento\Directory\Model\ResourceModel\Region\CollectionFactory as RegionCollectionFactory;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Locale\FormatInterface;
use Magento\Framework\Model\Context;
use Magento\Framework\Registry;
use Magento\Store\Api\Data\WebsiteInterface;
use Magento\Store\Model\StoreManagerInterface;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Tests the checks of table rates.
 */
class RateValidatorTest extends TestCase
{
    /** Values of a valid table rate, as the form sends them. */
    private const VALID = [
        'website_id'      => '1',
        'dest_country_id' => 'US',
        'dest_region_id'  => '12',
        'dest_zip'        => ' 90210 ',
        'condition_name'  => 'package_weight',
        'condition_value' => '10,5',
        'price'           => '4.95',
        'cost'            => '1'
    ];

    /**
     * Valid values are brought into the form of the table.
     *
     * @return void
     * @throws LocalizedException
     */
    public function testNormalizesValues(): void
    {
        $tableRate = $this->validate(self::VALID);

        $this->assertSame(
            [
                'website_id'      => 1,
                'dest_country_id' => 'US',
                'dest_region_id'  => 12,
                'dest_zip'        => '90210',
                'condition_name'  => 'package_weight',
                'condition_value' => '10.5000',
                'price'           => '4.9500',
                'cost'            => '1.0000'
            ],
            $tableRate->getData()
        );
    }

    /**
     * Empty destinations are saved as the shipping method looks for them.
     *
     * @return void
     * @throws LocalizedException
     */
    public function testEmptyDestinationMeansAny(): void
    {
        $values = ['dest_country_id' => '', 'dest_region_id' => '0', 'dest_zip' => '', 'cost' => ''];

        $tableRate = $this->validate($values + self::VALID);

        $this->assertSame('0', $tableRate->getData('dest_country_id'));
        $this->assertSame(0, $tableRate->getData('dest_region_id'));
        $this->assertSame('*', $tableRate->getData('dest_zip'));
        $this->assertSame('0', $tableRate->getData('cost'));
    }

    /**
     * Invalid values are rejected with a message.
     *
     * @dataProvider getInvalidValues
     *
     * @param string $field
     * @param string $value
     * @param string $message
     *
     * @return void
     * @throws LocalizedException
     */
    #[DataProvider('getInvalidValues')]
    public function testRejectsInvalidValues(string $field, string $value, string $message): void
    {
        $this->expectException(LocalizedException::class);
        $this->expectExceptionMessage($message);

        $this->validate([$field => $value] + self::VALID);
    }

    /**
     * Returns the field, its invalid value and the message.
     *
     * @return array
     * @phpstan-return array<string, array{string, string, string}>
     */
    public static function getInvalidValues(): array
    {
        return [
            'website'         => ['website_id', '77', 'Please select a website.'],
            'country'         => ['dest_country_id', 'XX', 'Please select a country.'],
            'region'          => ['dest_region_id', '79', 'The region does not belong to the country.'],
            'postcode'        => ['dest_zip', '12345678901', 'The postcode can have up to 10 characters.'],
            'condition'       => ['condition_name', 'other', 'Please select a condition.'],
            'letters'         => ['price', 'abc', 'in the field "Price"'],
            'empty price'     => ['price', '', 'in the field "Price"'],
            'negative price'  => ['price', '-3', 'in the field "Price"'],
            'number and text' => ['condition_value', '5 kg', 'in the field "Value"'],
            'too high'        => ['cost', '100000000', 'in the field "Cost"']
        ];
    }

    /**
     * A second table rate with the same values is rejected.
     *
     * @return void
     * @throws LocalizedException
     */
    public function testRejectsDuplicates(): void
    {
        $this->expectException(LocalizedException::class);
        $this->expectExceptionMessage('There is already a table rate');

        $this->validate(self::VALID, 1);
    }

    /**
     * The table rate itself is no duplicate.
     *
     * @return void
     * @throws LocalizedException
     */
    public function testExcludesItselfFromDuplicates(): void
    {
        $filters = [];

        $this->validate(['pk' => '5'] + self::VALID, 0, $filters);

        $this->assertSame(['neq' => 5], $filters['main_table.pk'] ?? null);
    }

    /**
     * Checks a table rate with the values.
     *
     * @param array $values
     * @phpstan-param array<string, string> $values
     * @param int $duplicates
     * @param array $filters filters of the search for duplicates
     * @phpstan-param array<string, mixed> $filters
     *
     * @return TableRate
     * @throws LocalizedException
     */
    private function validate(array $values, int $duplicates = 0, array &$filters = []): TableRate
    {
        $storeManager = $this->createStub(StoreManagerInterface::class);
        $storeManager->method('getWebsites')->willReturn([1 => $this->createStub(WebsiteInterface::class)]);

        $countrySource = $this->createStub(CountryAny::class);
        $countrySource->method('toOptions')->willReturn(['0' => 'Any', 'US' => 'United States']);

        $conditionSource = $this->createStub(ConditionSource::class);
        $conditionSource->method('toOptions')->willReturn(['package_weight' => __('Weight vs. Destination')]);

        $collection = $this->createStub(Collection::class);
        $collection->method('getSize')->willReturn($duplicates);
        $collection->method('addFieldToFilter')->willReturnCallback(
            function (string $field, mixed $condition) use (&$filters, $collection): Collection {
                $filters[$field] = $condition;

                return $collection;
            }
        );

        $collectionFactory = $this->createStub(CollectionFactory::class);
        $collectionFactory->method('create')->willReturn($collection);

        $localeFormat = $this->createStub(FormatInterface::class);
        $localeFormat->method('getNumber')->willReturnCallback(
            fn (string $value): float => (float)str_replace(',', '.', $value)
        );

        $validator = new RateValidator(
            $storeManager,
            $countrySource,
            $this->getRegionCollectionFactory(),
            $conditionSource,
            $collectionFactory,
            $localeFormat,
            new Variables()
        );

        $tableRate = new TableRate(
            $this->createStub(Context::class),
            $this->createStub(Registry::class),
            $this->createStub(TableRateResource::class)
        );
        $tableRate->setData($values);

        $validator->validate($tableRate);

        return $tableRate;
    }

    /**
     * Returns collections that only find the region 12 of the country US.
     *
     * @return RegionCollectionFactory
     */
    private function getRegionCollectionFactory(): RegionCollectionFactory
    {
        $filters = [];

        $collection = $this->createStub(RegionCollection::class);
        $collection->method('addFieldToFilter')->willReturnCallback(
            function (string $field, mixed $condition) use (&$filters, $collection): RegionCollection {
                $filters[$field] = $condition;

                return $collection;
            }
        );
        $collection->method('getSize')->willReturnCallback(
            function () use (&$filters): int {
                $expected = ['main_table.region_id' => ['eq' => 12], 'main_table.country_id' => ['eq' => 'US']];

                return $filters === $expected ? 1 : 0;
            }
        );

        $factory = $this->createStub(RegionCollectionFactory::class);
        $factory->method('create')->willReturn($collection);

        return $factory;
    }
}
