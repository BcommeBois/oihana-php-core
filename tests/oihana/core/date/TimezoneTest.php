<?php

namespace tests\oihana\core\date;

use DateTimeImmutable;
use DateTimeZone;

use oihana\core\date\Timezone;

use PHPUnit\Framework\TestCase;

use function oihana\core\date\isValidTimezone;

class TimezoneTest extends TestCase
{
    public function testUtcIsTheIdentifierPhpKnows() : void
    {
        $this->assertSame( 'UTC' , Timezone::UTC ) ;
        $this->assertTrue( isValidTimezone( Timezone::UTC ) ) ;
        $this->assertSame( 0 , new DateTimeZone( Timezone::UTC )->getOffset( new DateTimeImmutable( '2026-07-14' ) ) ) ;
    }
}
