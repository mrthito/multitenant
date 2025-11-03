<?php

namespace MrThito\MultiTenant\Facade;

use Illuminate\Support\Facades\Facade;

class MultiTenant extends Facade
{
    /**
     * Get the registered name of the component.
     */
    protected static function getFacadeAccessor(): string
    {
        return 'multitenant';
    }
}
