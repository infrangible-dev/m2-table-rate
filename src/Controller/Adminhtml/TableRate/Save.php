<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\TableRate\Controller\Adminhtml\TableRate;

use Infrangible\BackendWidget\Model\Backend\Session;
use Infrangible\Core\Helper\Instances;
use Infrangible\Core\Helper\Registry;
use Infrangible\TableRate\Model\RateValidator;
use Infrangible\TableRate\Model\TableRate as TableRateModel;
use Infrangible\TableRate\Traits\TableRate;
use Magento\Backend\App\Action\Context;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Model\AbstractModel;
use Psr\Log\LoggerInterface;

/**
 * Saves a table rate.
 */
class Save extends \Infrangible\BackendWidget\Controller\Backend\Object\Save
{
    use TableRate;

    /**
     * @param Registry $registryHelper
     * @param Instances $instanceHelper
     * @param Context $context
     * @param LoggerInterface $logging
     * @param Session $session
     * @param RateValidator $rateValidator
     */
    public function __construct(
        Registry $registryHelper,
        Instances $instanceHelper,
        Context $context,
        LoggerInterface $logging,
        Session $session,
        protected RateValidator $rateValidator
    ) {
        parent::__construct($registryHelper, $instanceHelper, $context, $logging, $session);
    }

    /**
     * Checks the values; an exception is shown as message above the form.
     *
     * @param AbstractModel $object
     *
     * @return void
     * @throws LocalizedException
     */
    protected function beforeSave(AbstractModel $object): void
    {
        if ($object instanceof TableRateModel) {
            $this->rateValidator->validate($object);
        }
    }

    /**
     * Returns the message after adding.
     *
     * @return string
     */
    protected function getObjectCreatedMessage(): string
    {
        return (string)__('The table rate was created successfully.');
    }

    /**
     * Returns the message after editing.
     *
     * @return string
     */
    protected function getObjectUpdatedMessage(): string
    {
        return (string)__('The table rate was updated successfully.');
    }
}
