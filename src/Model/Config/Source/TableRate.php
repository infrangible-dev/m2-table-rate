<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\TableRate\Model\Config\Source;

use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Phrase;
use Magento\OfflineShipping\Model\Config\Source\Tablerate as CarrierSource;

/**
 * The conditions of table rates: weight, order subtotal or number of items.
 */
class TableRate extends CarrierSource
{
    /**
     * Returns the conditions as value => label.
     *
     * @return array
     * @phpstan-return array<string, Phrase>
     * @throws LocalizedException
     */
    public function toOptions(): array
    {
        return $this->_carrierTablerate->getCode('condition_name');
    }
}
