<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\TableRate\Model\ResourceModel\TableRate;

use Magento\OfflineShipping\Model\ResourceModel\Carrier\Tablerate\Collection as CarrierCollection;

/**
 * Collection of table rates, on the table of Magento's shipping method.
 */
class Collection extends CarrierCollection
{
}
