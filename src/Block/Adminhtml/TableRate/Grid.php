<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\TableRate\Block\Adminhtml\TableRate;

use Exception;
use Infrangible\TableRate\Model\Config\Source\CountryAny;
use Infrangible\TableRate\Model\Config\Source\TableRate;
use Magento\Framework\Data\Collection\AbstractDb;

/**
 * Grid of the table rates.
 */
class Grid extends \Infrangible\BackendWidget\Block\Grid
{
    /**
     * The collection needs no changes.
     *
     * @param AbstractDb $collection
     *
     * @return void
     */
    // phpcs:ignore Magento2.CodeAnalysis.EmptyBlock -- required by the parent class
    protected function prepareCollection(AbstractDb $collection): void
    {
    }

    /**
     * Adds the columns.
     *
     * @return void
     * @throws Exception
     */
    protected function prepareFields(): void
    {
        $this->addWebsiteNameColumn('website_id');
        $this->addOptionsClassColumn('dest_country_id', (string)__('Country'), CountryAny::class);
        $this->addRegionAnyColumn('dest_region_id', (string)__('Region'));
        $this->addTextColumn('dest_zip', (string)__('Postcode'));
        $this->addOptionsClassColumn('condition_name', (string)__('Condition'), TableRate::class);
        $this->addNumberColumn('condition_value', (string)__('Value'));
        $this->addNumberColumn('price', (string)__('Price'));
        $this->addNumberColumn('cost', (string)__('Cost'));
    }

    /**
     * Returns the columns that are hidden by default: none.
     *
     * @return string[]
     */
    protected function getHiddenFieldNames(): array
    {
        return [];
    }
}
