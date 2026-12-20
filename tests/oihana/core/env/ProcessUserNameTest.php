<?php

namespace tests\oihana\core\env ;

use PHPUnit\Framework\Attributes\CoversFunction;
use PHPUnit\Framework\TestCase;

use function oihana\core\env\processUserName ;

/**
 * Tests that `processUserName()` names the account the process runs as, and `null` when it cannot.
 */
#[CoversFunction( 'oihana\core\env\processUserName' )]
class ProcessUserNameTest extends TestCase
{
    /**
     * With the posix extension, the name of the effective account ; without it, `null`.
     */
    public function testItNamesTheEffectiveAccountOfTheProcessOrNothing() :void
    {
        $expected = null ;

        if ( function_exists( 'posix_geteuid' ) && function_exists( 'posix_getpwuid' ) )
        {
            $account  = posix_getpwuid( posix_geteuid() ) ;
            $expected = is_array( $account ) && $account[ 'name' ] !== '' ? $account[ 'name' ] : null ;
        }

        $this->assertSame( $expected , processUserName() ) ;
    }

    public function testItIsNeverAnEmptyString() :void
    {
        $this->assertNotSame( '' , processUserName() ) ;
    }

    public function testItReadsTheSameNameTwice() :void
    {
        $this->assertSame( processUserName() , processUserName() ) ;
    }
}
