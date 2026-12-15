<?php

declare(strict_types=1);

namespace tests\oihana\core\accessors;

use function oihana\core\accessors\resolveParentPath;

use PHPUnit\Framework\TestCase;
use stdClass;

/**
 * A document holding a typed property that nothing has filled yet.
 */
final class UnfilledHolder
{
    /** Declared with no default — uninitialized. */
    public null|array|string $object ;
}

final class ResolveParentPathTest extends TestCase
{
    public function testASingleSegmentGivesTheDocumentItself(): void
    {
        $doc = [ 'name' => 'Alice' ] ;

        $this->assertSame( $doc , resolveParentPath( $doc , [ 'name' ] ) ) ;
    }

    public function testFindsTheParentInAnArray(): void
    {
        $doc = [ 'user' => [ 'address' => [ 'city' => 'Lyon' ] ] ] ;

        $this->assertSame( [ 'city' => 'Lyon' ] , resolveParentPath( $doc , [ 'user' , 'address' , 'city' ] ) ) ;
    }

    public function testFindsTheParentInAnObject(): void
    {
        $address = (object) [ 'city' => 'Lyon' ] ;
        $doc     = (object) [ 'user' => (object) [ 'address' => $address ] ] ;

        $this->assertSame( $address , resolveParentPath( $doc , [ 'user' , 'address' , 'city' ] ) ) ;
    }

    public function testWalksThroughAMixedStructure(): void
    {
        $address = (object) [ 'city' => 'Lyon' ] ;
        $doc     = (object) [ 'user' => [ 'address' => $address ] ] ;

        $this->assertSame( $address , resolveParentPath( $doc , [ 'user' , 'address' , 'city' ] ) ) ;
    }

    public function testTheLastSegmentIsNotLookedAt(): void
    {
        $doc = [ 'user' => [ 'name' => 'Alice' ] ] ;

        $this->assertSame( [ 'name' => 'Alice' ] , resolveParentPath( $doc , [ 'user' , 'age' ] ) ) ;
    }

    public function testAMissingStepGivesNull(): void
    {
        $doc = (object) [ 'name' => 'Alice' ] ;

        $this->assertNull( resolveParentPath( $doc , [ 'user' , 'name' ] ) ) ;
        $this->assertEquals( (object) [ 'name' => 'Alice' ] , $doc ) ;
    }

    public function testAStepHoldingNullGivesNull(): void
    {
        $doc = (object) [ 'user' => null ] ;

        $this->assertNull( resolveParentPath( $doc , [ 'user' , 'name' ] ) ) ;
        $this->assertNull( $doc->user ) ;
    }

    public function testAStepHoldingAScalarGivesNullAndKeepsIt(): void
    {
        $doc = (object) [ 'user' => 'Alice' ] ;

        $this->assertNull( resolveParentPath( $doc , [ 'user' , 'name' ] ) ) ;
        $this->assertSame( 'Alice' , $doc->user ) ;
    }

    public function testAnUninitializedTypedPropertyGivesNull(): void
    {
        $holder = new UnfilledHolder() ;

        $this->assertNull( resolveParentPath( $holder , [ 'object' , 'category' ] ) ) ;
        $this->assertSame( [] , get_object_vars( $holder ) ) ;
    }

    public function testAMagicPropertyIsFollowed(): void
    {
        $user = (object) [ 'name' => 'Alice' ] ;
        $doc  = new class( $user )
        {
            public function __construct( private stdClass $user ) {}

            public function __get( string $name ) :mixed
            {
                return $name === 'user' ? $this->user : null ;
            }
        } ;

        $this->assertSame( $user , resolveParentPath( $doc , [ 'user' , 'name' ] ) ) ;
        $this->assertNull( resolveParentPath( $doc , [ 'other' , 'name' ] ) ) ;
    }

    public function testAnArrayIsReturnedAsACopy(): void
    {
        $doc    = [ 'user' => [ 'name' => 'Alice' ] ] ;
        $parent = resolveParentPath( $doc , [ 'user' , 'name' ] ) ;

        $parent[ 'name' ] = 'Bob' ;

        $this->assertSame( 'Alice' , $doc[ 'user' ][ 'name' ] ) ;
    }
}
