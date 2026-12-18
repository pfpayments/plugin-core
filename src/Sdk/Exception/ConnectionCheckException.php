<?php

declare(strict_types=1);

namespace PostFinanceCheckout\PluginCore\Sdk\Exception;

use PostFinanceCheckout\PluginCore\SharedKernel\AbstractDomainException;

/**
 * Thrown when the connection could not be checked, e.g. because the API could not be reached.
 */
class ConnectionCheckException extends AbstractDomainException
{
}
