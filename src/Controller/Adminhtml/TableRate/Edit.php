<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\TableRate\Controller\Adminhtml\TableRate;

use Infrangible\TableRate\Traits\TableRate;

/**
 * Shows the form of a table rate.
 */
class Edit extends \Infrangible\BackendWidget\Controller\Backend\Object\Edit
{
    use TableRate;
}
