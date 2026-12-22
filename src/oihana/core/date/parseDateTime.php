<?php

namespace oihana\core\date ;

use DateMalformedStringException ;
use DateTimeImmutable ;
use DateTimeZone ;

/**
 * Reads a date : the moment a string tells, or null when there is none or it cannot be read.
 *
 * The `$timezone` parameter is used only to **interpret** a string that carries no offset of its own, as
 * {@see formatDateTime()} does : `2027-03-31T23:59:59+02:00` and `2027-03-31T21:59:59Z` keep theirs. Every form
 * {@see DateTimeImmutable} reads is read — a date, a date and a time, `@` and a timestamp, a relative date.
 *
 * It never throws : an empty string, a string that cannot be read and an unknown timezone all give null. Write a date
 * read here with {@see formatDateTime()}.
 *
 * @param string|null $date     The date to read.
 * @param string      $timezone The timezone of a date without an offset. Defaults to {@see Timezone::UTC}.
 *
 * @return DateTimeImmutable|null The date ; null when it is null, empty or blank, when it cannot be read, or when the
 *                                timezone is not one.
 *
 * @example
 * ```php
 * parseDateTime( '2027-03-31T23:59:59+02:00' ) ;             // 2027-03-31 23:59:59 +02:00
 * parseDateTime( '2027-03-31' ) ;                            // 2027-03-31 00:00:00 UTC
 * parseDateTime( '2027-03-31 09:30' , 'Europe/Paris' ) ;     // 2027-03-31 09:30:00 Europe/Paris
 * parseDateTime( 'last day of march 2027' ) ;                // 2027-03-31 00:00:00 UTC
 * parseDateTime( 'not a date' ) ;                            // null
 * parseDateTime( '   ' ) ;                                   // null
 * ```
 *
 * @package oihana\core\date
 * @author  Marc Alcaraz
 * @since   1.5.0
 */
function parseDateTime( ?string $date , string $timezone = Timezone::UTC ) :?DateTimeImmutable
{
    if ( $date === null || trim( $date ) === '' || !isValidTimezone( $timezone ) )
    {
        return null ;
    }

    try
    {
        return new DateTimeImmutable( $date , new DateTimeZone( $timezone ) ) ;
    }
    catch ( DateMalformedStringException )
    {
        return null ;
    }
}
