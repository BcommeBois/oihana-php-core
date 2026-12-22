<?php

namespace oihana\core\date ;

use DateTimeImmutable ;
use DateTimeInterface ;
use DateTimeZone ;

/**
 * Writes a date in a format : in its own timezone, or in UTC when the format asks for a literal `Z`.
 *
 * `Z` is the ISO-8601 designator for UTC : a format that ends on an escaped `\Z`, as {@see DateFormat::ZULU} and
 * {@see DateFormat::DEFAULT} do, is written once the date is converted to UTC, so that the suffix tells the truth. A
 * format carrying a real offset token (`P`, `O`, `T`) keeps the timezone of the date, that token saying which one it is.
 *
 * Nothing is read, so nothing can fail : it never throws, where {@see formatDateTime()} reads a string and may. The date
 * given is not changed. Read a date with {@see parseDateTime()}.
 *
 * @param DateTimeInterface $date   The date to write.
 * @param string|null       $format The format, compatible with `DateTimeInterface::format()`. If null,
 *                                  {@see DateFormat::DEFAULT} is used (ISO 8601 UTC with milliseconds).
 *
 * @return string The date written.
 *
 * @example
 * ```php
 * $date = new DateTimeImmutable( '2027-03-31T23:59:59+02:00' ) ;
 *
 * echo formatDate( $date , DateFormat::ZULU ) ;   // '2027-03-31T21:59:59Z'
 * echo formatDate( $date ) ;                      // '2027-03-31T21:59:59.000Z'
 * echo formatDate( $date , DATE_ATOM ) ;          // '2027-03-31T23:59:59+02:00'
 * echo formatDate( $date , 'd/m/Y H:i' ) ;        // '31/03/2027 23:59'
 * ```
 *
 * @package oihana\core\date
 * @author  Marc Alcaraz
 * @since   1.5.0
 */
function formatDate( DateTimeInterface $date , ?string $format = DateFormat::DEFAULT ) :string
{
    $format ??= DateFormat::DEFAULT ;
    $date     = DateTimeImmutable::createFromInterface( $date ) ;

    if ( hasLiteralZulu( $format ) )
    {
        $date = $date->setTimezone( new DateTimeZone( Timezone::UTC ) ) ;
    }

    return $date->format( $format ) ;
}
