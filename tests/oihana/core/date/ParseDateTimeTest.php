<?php

namespace tests\oihana\core\date ;

use DateTimeImmutable ;

use PHPUnit\Framework\Attributes\CoversFunction ;
use PHPUnit\Framework\TestCase ;

use function oihana\core\date\parseDateTime ;

/**
 * Tests of {@see parseDateTime()} : a date read, or null.
 *
 * @package tests\oihana\core\date
 * @author  Marc Alcaraz
 */
#[CoversFunction( 'oihana\core\date\parseDateTime' )]
final class ParseDateTimeTest extends TestCase
{
    public function testADateWithAnOffsetKeepsIt() :void
    {
        $date = parseDateTime( '2027-03-31T23:59:59+02:00' , 'Asia/Tokyo' ) ;

        $this->assertInstanceOf( DateTimeImmutable::class , $date ) ;
        $this->assertSame( '2027-03-31T23:59:59+02:00' , $date->format( DATE_ATOM ) , 'the timezone given is not used' ) ;
        $this->assertSame( '2027-03-31T21:59:59+00:00' , parseDateTime( '2027-03-31T21:59:59Z' )?->format( DATE_ATOM ) ) ;
    }

    public function testADateWithoutAnOffsetIsReadInTheTimezoneGiven() :void
    {
        $this->assertSame( '2027-03-31T00:00:00+00:00' , parseDateTime( '2027-03-31' )?->format( DATE_ATOM ) , 'UTC by default' ) ;
        $this->assertSame( '2027-03-31T09:30:00+02:00' , parseDateTime( '2027-03-31 09:30' , 'Europe/Paris' )?->format( DATE_ATOM ) ) ;
    }

    public function testATimestampAndARelativeDateAreRead() :void
    {
        $this->assertSame( '2027-03-31T21:59:59+00:00' , parseDateTime( '@1806530399' )?->format( DATE_ATOM ) ) ;
        $this->assertSame( '2027-03-31T00:00:00+00:00' , parseDateTime( 'last day of march 2027' )?->format( DATE_ATOM ) ) ;
    }

    public function testNothingToReadGivesNull() :void
    {
        $this->assertNull( parseDateTime( null  ) ) ;
        $this->assertNull( parseDateTime( ''    ) ) ;
        $this->assertNull( parseDateTime( '   ' ) ) ;
    }

    public function testWhatCannotBeReadGivesNull() :void
    {
        $this->assertNull( parseDateTime( 'not a date' ) ) ;
        $this->assertNull( parseDateTime( '2027-13-45T99:99:99Z' ) ) ;
        $this->assertNull( parseDateTime( '2027-03-31' , 'Invalid/Timezone' ) , 'an unknown timezone' ) ;
    }
}
