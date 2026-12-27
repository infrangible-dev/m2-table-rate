<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\TableRate\Traits;

/**
 * Settings of the grid and the form of table rates for their controllers.
 */
trait TableRate
{
    /**
     * Returns the key of the module.
     *
     * @return string
     */
    protected function getModuleKey(): string
    {
        return 'Infrangible_TableRate';
    }

    /**
     * Returns the name of the model.
     *
     * @return string
     */
    protected function getObjectName(): string
    {
        return 'TableRate';
    }

    /**
     * Returns the field with the ID.
     *
     * @return string|null
     */
    protected function getObjectField(): ?string
    {
        return 'pk';
    }

    /**
     * Returns the key of the ACL resource.
     *
     * @return string
     */
    protected function getResourceKey(): string
    {
        return 'infrangible_tablerate';
    }

    /**
     * Returns the key of the menu entry.
     *
     * @return string
     */
    protected function getMenuKey(): string
    {
        return 'infrangible_tablerate_manage';
    }

    /**
     * Returns the title of the pages.
     *
     * @return string
     */
    protected function getTitle(): string
    {
        return (string)__('Table Rates');
    }

    /**
     * Table rates can be added.
     *
     * @return bool
     */
    protected function allowAdd(): bool
    {
        return true;
    }

    /**
     * Table rates can be edited.
     *
     * @return bool
     */
    protected function allowEdit(): bool
    {
        return true;
    }

    /**
     * There is no page that only shows a table rate.
     *
     * @return bool
     */
    protected function allowView(): bool
    {
        return false;
    }

    /**
     * Table rates can be deleted.
     *
     * @return bool
     */
    protected function allowDelete(): bool
    {
        return true;
    }

    /**
     * Returns the message for unknown IDs.
     *
     * @return string
     */
    protected function getObjectNotFoundMessage(): string
    {
        return (string)__('Could not find the table rate with id: %s');
    }
}
