<?php

declare(strict_types=1);

namespace tests\oihana\core\accessors;

use function oihana\core\accessors\hasKeyValue;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

/**
 * A document holding a typed property that nothing has filled yet.
 */
final class UnfilledRecord
{
    /** Declared with no default — uninitialized. */
    public null|array|string $object ;
}

final class HasKeyValueTest extends TestCase
{
    public function testHasKeyInFlatArray(): void
    {
        $doc = ['name' => 'Alice', 'age' => 30 , 'empty' => null ];
        $this->assertTrue(hasKeyValue($doc, 'name'));
        $this->assertTrue(hasKeyValue($doc, 'empty'));
        $this->assertFalse(hasKeyValue($doc, 'email'));
    }

    public function testHasKeyInFlatObject(): void
    {
        $doc = (object)['title' => 'Book', 'pages' => 100 , 'empty' => null ];
        $this->assertTrue(hasKeyValue($doc, 'title'));
        $this->assertFalse(hasKeyValue($doc, 'author'));
        $this->assertTrue(hasKeyValue($doc, 'empty'));
    }

    public function testHasNestedKeyArray(): void
    {
        $doc = ['user' => ['profile' => ['name' => 'Alice']]];
        $this->assertTrue(hasKeyValue($doc, 'user.profile.name'));
        $this->assertFalse(hasKeyValue($doc, 'user.profile.email'));
    }

    public function testHasNestedKeyObject(): void
    {
        $doc = (object)[
            'user' => (object)[
                'profile' => (object)[
                    'name'  => 'Alice' ,
                    'empty' => null ,
                ]
            ]
        ];
        $this->assertTrue(hasKeyValue($doc, 'user.profile.name'));
        $this->assertTrue(hasKeyValue($doc, 'user.profile.empty'));
        $this->assertFalse(hasKeyValue($doc, 'user.profile.email'));
    }

    public function testCustomSeparator(): void
    {
        $doc = ['foo' => ['bar' => ['baz' => 123]]];
        $this->assertTrue(hasKeyValue($doc, 'foo/bar/baz', '/', true));
    }

    public function testEmptyKeyThrowsException(): void
    {
        $this->expectException(InvalidArgumentException::class);
        hasKeyValue(['x' => 1], '');
    }

    public function testEmptySeparatorThrowsException(): void
    {
        $this->expectException(InvalidArgumentException::class);
        hasKeyValue(['x' => 1], 'x', '');
    }

    public function testWrongForcedTypeArray(): void
    {
        $this->expectException(InvalidArgumentException::class);
        hasKeyValue((object)['x' => 1], 'x', '.', true);
    }

    public function testWrongForcedTypeObject(): void
    {
        $this->expectException(InvalidArgumentException::class);
        hasKeyValue(['x' => 1], 'x', '.', false);
    }

    public function testMagicGetIsNotDetected(): void
    {
        $doc = new class {
            public function __get(string $name): mixed
            {
                return 'foo';
            }
        };

        $this->assertFalse(hasKeyValue($doc, 'foo'));
    }

    public function testHasKeyValueWalksIntoAMixedStructure() : void
    {
        $document = [ 'data' => (object) [ 'name' => 'Alice' ] ] ;

        $this->assertTrue ( hasKeyValue( $document , 'data.name' ) ) ;
        $this->assertFalse( hasKeyValue( $document , 'data.nope' ) ) ;

        $inverse = (object) [ 'data' => [ 'name' => 'Bob' ] ] ;

        $this->assertTrue ( hasKeyValue( $inverse , 'data.name' ) ) ;
        $this->assertFalse( hasKeyValue( $inverse , 'data.nope' ) ) ;
    }

    // ------------------------------------------------- a check never writes

    public function testAMissingStepIsNotCreated(): void
    {
        $doc = (object) [ 'x' => 1 ] ;

        $this->assertFalse( hasKeyValue( $doc , 'a.b' ) ) ;
        $this->assertEquals( (object) [ 'x' => 1 ] , $doc ) ;
    }

    public function testAStepHoldingAScalarIsKept(): void
    {
        $doc = (object) [ 'a' => 'Bob' ] ;

        $this->assertFalse( hasKeyValue( $doc , 'a.b' ) ) ;
        $this->assertSame( 'Bob' , $doc->a ) ;
    }

    public function testAnUninitializedTypedStepIsNotFound(): void
    {
        $doc = new UnfilledRecord() ;

        $this->assertFalse( hasKeyValue( $doc , 'object.category' ) ) ;
        $this->assertSame( [] , get_object_vars( $doc ) ) ;
    }
}
