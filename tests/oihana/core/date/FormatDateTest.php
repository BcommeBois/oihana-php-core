<?php

namespace tests\oihana\core\date ;

use DateTime ;
use DateTimeImmutable ;

use oihana\core\date\DateFormat ;

use PHPUnit\Framework\Attributes\CoversFunction ;
use PHPUnit\Framework\TestCase ;

use function oihana\core\date\formatDate ;

/**
 * Tests of {@see formatDate()} : a date written, in its timezone or in UTC for a literal Z.
 *
 * @package tests\oihana\core\date
 * @author  Marc Alcaraz
 */
#[CoversFunction( 'oihana\core\date\formatDate' )]
final class FormatDateTest extends TestCase
{
    public function testALiteralZWritesTheDateInUtc() :void
    {
        $date = new DateTimeImmutable( '2027-03-31T23:59:59+02:00' ) ;

        $this->assertSame( '2027-03-31T21:59:59Z'     , formatDate( $date , DateFormat::ZULU ) ) ;
        $this->assertSame( '2027-03-31T21:59:59.000Z' , formatDate( $date ) , 'the default format' ) ;
        $this->assertSame( '2027-03-31T21:59:59.000Z' , formatDate( $date , null ) , 'null, the default format' ) ;
    }

    public function testAnotherFormatKeepsTheTimezoneOfTheDate() :void
    {
        $date = new DateTimeImmutable( '2027-03-31T23:59:59+02:00' ) ;

        $this->assertSame( '2027-03-31T23:59:59+02:00' , formatDate( $date , DATE_ATOM ) ) ;
        $this->assertSame( '31/03/2027 23:59'          , formatDate( $date , 'd/m/Y H:i' ) ) ;
    }

    public function testTheDateGivenIsNotChanged() :void
    {
        $date = new DateTime( '2027-03-31T23:59:59+02:00' ) ;

        $this->assertSame( '2027-03-31T21:59:59Z' , formatDate( $date , DateFormat::ZULU ) , 'a mutable date' ) ;
        $this->assertSame( '2027-03-31T23:59:59+02:00' , $date->format( DATE_ATOM ) ) ;
    }
}
