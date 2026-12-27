<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\TableRate\Model\ResourceModel;

use Magento\OfflineShipping\Model\ResourceModel\Carrier\Tablerate as CarrierTablerate;

/**
 * Resource model of table rates, on the table of Magento's shipping method.
 */
class TableRate extends CarrierTablerate
{
}
