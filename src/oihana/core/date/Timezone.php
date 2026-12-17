<?php

namespace oihana\core\date ;

/**
 * Defines the timezone identifiers the library names itself.
 *
 * Using these constants instead of the raw identifiers keeps the producers in sync — for
 * instance the default timezone shared by {@see formatDateTime()} and {@see now()}, and the
 * one a literal `Z` converts to.
 *
 * @example
 * ```php
 * use oihana\core\date\Timezone;
 * use function oihana\core\date\formatDateTime;
 *
 * echo formatDateTime( '2025-07-20T09:30:00' , Timezone::UTC , DATE_ATOM ) ; // 2025-07-20T09:30:00+00:00
 * ```
 *
 * @package oihana\core\date
 * @author  Marc Alcaraz (ekameleon)
 */
class Timezone
{
    /**
     * Coordinated Universal Time — the timezone of a date written with a literal `Z`.
     *
     * Type: string
     */
    public const string UTC = 'UTC' ;
}
