<?php

namespace MrThito\MultiTenant\Exceptions;

use Exception;

class TenantNotFoundException extends Exception
{
    protected $message = 'Tenant not found.';
}
