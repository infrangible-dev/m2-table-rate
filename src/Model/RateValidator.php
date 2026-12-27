<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\TableRate\Model;

use FeWeDev\Base\Variables;
use Infrangible\TableRate\Model\Config\Source\CountryAny;
use Infrangible\TableRate\Model\Config\Source\TableRate as ConditionSource;
use Infrangible\TableRate\Model\ResourceModel\TableRate\CollectionFactory;
use Magento\Directory\Model\ResourceModel\Region\CollectionFactory as RegionCollectionFactory;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Locale\FormatInterface;
use Magento\Framework\Phrase;
use Magento\Store\Model\StoreManagerInterface;

/**
 * Checks a table rate with the rules of Magento's CSV import and sets the values the shipping method looks for.
 */
class RateValidator
{
    /** The postcode of rates for all postcodes. */
    public const ANY_POSTCODE = '*';

    /** Length of the postcode in the table. */
    public const POSTCODE_LENGTH = 10;

    /** The highest number of the table. */
    public const MAX_NUMBER = 99999999.9999;

    /**
     * @param StoreManagerInterface $storeManager
     * @param CountryAny $countrySource
     * @param RegionCollectionFactory $regionCollectionFactory
     * @param ConditionSource $conditionSource
     * @param CollectionFactory $collectionFactory
     * @param FormatInterface $localeFormat
     * @param Variables $variables
     */
    public function __construct(
        protected StoreManagerInterface $storeManager,
        protected CountryAny $countrySource,
        protected RegionCollectionFactory $regionCollectionFactory,
        protected ConditionSource $conditionSource,
        protected CollectionFactory $collectionFactory,
        protected FormatInterface $localeFormat,
        protected Variables $variables
    ) {
    }

    /**
     * Checks the values of the table rate and brings them into the form of the table.
     *
     * @param TableRate $tableRate
     *
     * @return void
     * @throws LocalizedException if a value is not valid, or if there is already such a table rate
     */
    public function validate(TableRate $tableRate): void
    {
        $websiteId = $this->getId($tableRate, 'website_id');

        if (! array_key_exists($websiteId, $this->storeManager->getWebsites())) {
            throw new LocalizedException(__('Please select a website.'));
        }

        $countryId = $this->getCountryId($tableRate);

        $values = [
            'website_id'      => $websiteId,
            'dest_country_id' => $countryId,
            'dest_region_id'  => $this->getRegionId($tableRate, $countryId),
            'dest_zip'        => $this->getPostcode($tableRate),
            'condition_name'  => $this->getConditionName($tableRate),
            'condition_value' => $this->getNumber($tableRate, 'condition_value', __('Value'))
        ];

        $prices = [
            'price' => $this->getNumber($tableRate, 'price', __('Price')),
            'cost'  => $this->getText($tableRate, 'cost') === '' ? '0' :
                $this->getNumber($tableRate, 'cost', __('Cost'))
        ];

        $this->checkUnique($tableRate, $values);

        $tableRate->addData($values + $prices);
    }

    /**
     * Returns the country, 0 for any.
     *
     * @param TableRate $tableRate
     *
     * @return string
     * @throws LocalizedException
     */
    protected function getCountryId(TableRate $tableRate): string
    {
        $countryId = $this->getText($tableRate, 'dest_country_id');

        if ($countryId === '') {
            return CountryAny::ANY;
        }

        if (! array_key_exists($countryId, $this->countrySource->toOptions())) {
            throw new LocalizedException(__('Please select a country.'));
        }

        return $countryId;
    }

    /**
     * Returns the region of the country, 0 for any.
     *
     * @param TableRate $tableRate
     * @param string $countryId
     *
     * @return int
     * @throws LocalizedException
     */
    protected function getRegionId(TableRate $tableRate, string $countryId): int
    {
        $regionId = $this->getId($tableRate, 'dest_region_id');

        if ($regionId === 0) {
            return 0;
        }

        $collection = $this->regionCollectionFactory->create();

        $collection->addFieldToFilter('main_table.region_id', ['eq' => $regionId]);
        $collection->addFieldToFilter('main_table.country_id', ['eq' => $countryId]);

        if ($collection->getSize() === 0) {
            throw new LocalizedException(__('The region does not belong to the country.'));
        }

        return $regionId;
    }

    /**
     * Returns the postcode, an asterisk for any.
     *
     * @param TableRate $tableRate
     *
     * @return string
     * @throws LocalizedException
     */
    protected function getPostcode(TableRate $tableRate): string
    {
        $postcode = $this->getText($tableRate, 'dest_zip');

        if (mb_strlen($postcode) > self::POSTCODE_LENGTH) {
            throw new LocalizedException(__('The postcode can have up to %1 characters.', self::POSTCODE_LENGTH));
        }

        return $postcode === '' ? self::ANY_POSTCODE : $postcode;
    }

    /**
     * Returns the condition.
     *
     * @param TableRate $tableRate
     *
     * @return string
     * @throws LocalizedException
     */
    protected function getConditionName(TableRate $tableRate): string
    {
        $conditionName = $this->getText($tableRate, 'condition_name');

        if (! array_key_exists($conditionName, $this->conditionSource->toOptions())) {
            throw new LocalizedException(__('Please select a condition.'));
        }

        return $conditionName;
    }

    /**
     * Returns a number of the table, with four decimal places; the decimal separator may be a comma.
     *
     * @param TableRate $tableRate
     * @param string $field
     * @param Phrase $label
     *
     * @return string
     * @throws LocalizedException
     */
    protected function getNumber(TableRate $tableRate, string $field, Phrase $label): string
    {
        $text = $this->getText($tableRate, $field);

        $number = preg_match('/^\d+([.,]\d+)*$/', $text) === 1 ? $this->localeFormat->getNumber($text) : null;

        if ($number === null || $number > self::MAX_NUMBER) {
            throw new LocalizedException(
                __('Please enter a number from 0 to %1 in the field "%2".', self::MAX_NUMBER, $label)
            );
        }

        return sprintf('%.4F', $number);
    }

    /**
     * Checks that there is no other table rate with the same values, which the table does not allow.
     *
     * @param TableRate $tableRate
     * @param array $values
     * @phpstan-param array<string, int|string> $values
     *
     * @return void
     * @throws LocalizedException
     */
    protected function checkUnique(TableRate $tableRate, array $values): void
    {
        $collection = $this->collectionFactory->create();

        foreach ($values as $field => $value) {
            $collection->addFieldToFilter('main_table.' . $field, ['eq' => $value]);
        }

        $id = $this->getId($tableRate, 'pk');

        if ($id > 0) {
            $collection->addFieldToFilter('main_table.pk', ['neq' => $id]);
        }

        if ($collection->getSize() > 0) {
            throw new LocalizedException(
                __('There is already a table rate with the same website, destination, condition and value.')
            );
        }
    }

    /**
     * Returns the ID in a field, 0 if there is none.
     *
     * @param TableRate $tableRate
     * @param string $field
     *
     * @return int
     */
    protected function getId(TableRate $tableRate, string $field): int
    {
        $text = $this->getText($tableRate, $field);

        return ctype_digit($text) ? $this->variables->intValue($text) : 0;
    }

    /**
     * Returns the text of a field without surrounding spaces.
     *
     * @param TableRate $tableRate
     * @param string $field
     *
     * @return string
     */
    protected function getText(TableRate $tableRate, string $field): string
    {
        return trim($this->variables->stringValueOrDefault($tableRate->getData($field)));
    }
}
