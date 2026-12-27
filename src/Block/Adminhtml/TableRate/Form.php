<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\TableRate\Block\Adminhtml\TableRate;

use Infrangible\TableRate\Model\Config\Source\CountryAny;
use Infrangible\TableRate\Model\Config\Source\TableRate;

/**
 * Form of a table rate.
 */
class Form extends \Infrangible\BackendWidget\Block\Form
{
    /**
     * Adds the fields.
     *
     * @param \Magento\Framework\Data\Form $form
     *
     * @return void
     */
    protected function prepareFields(\Magento\Framework\Data\Form $form): void
    {
        $fieldSet = $form->addFieldset('general', ['legend' => __('General')]);

        $this->addWebsiteSelectField($fieldSet, 'website_id');
        $this->addOptionsClassField(
            $fieldSet,
            'dest_country_id',
            (string)__('Country'),
            CountryAny::class,
            CountryAny::ANY
        );
        $this->addRegionAnyField($fieldSet, 'dest_region_id', (string)__('Region'));
        $this->addTextField($fieldSet, 'dest_zip', (string)__('Postcode'));
        $this->addOptionsClassField(
            $fieldSet,
            'condition_name',
            (string)__('Condition'),
            TableRate::class,
            'package_weight'
        );
        $this->addTextField($fieldSet, 'condition_value', (string)__('Value'), true);
        $this->addTextField($fieldSet, 'price', (string)__('Price'), true);
        $this->addTextField($fieldSet, 'cost', (string)__('Cost'));

        $form->getElement('dest_zip')?->setData('note', __('Leave empty or enter * for all postcodes.'));
        $form->getElement('condition_value')?->setData('note', __('The rate applies from this value.'));
    }
}
