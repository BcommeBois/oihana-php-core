<?php

declare(strict_types=1);

namespace tests\oihana\core\strings;

use function oihana\core\strings\isEnclosed;

use Generator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class IsEnclosedTest extends TestCase
{
    /**
     * @return Generator<string, array{0: string, 1: string, 2: string, 3: bool}>
     */
    public static function expressions(): Generator
    {
        yield 'one pair'                             => [ '(a || b)'                  , '('  , ')'  , true  ] ;
        yield 'nested pairs'                         => [ '((a) || (b))'              , '('  , ')'  , true  ] ;
        yield 'nothing between'                      => [ '()'                        , '('  , ')'  , true  ] ;
        yield 'two pairs side by side'               => [ '(a) || (b)'                , '('  , ')'  , false ] ;
        yield 'three pairs side by side'             => [ '(a) || (b) || (c)'         , '('  , ')'  , false ] ;
        yield 'nested pairs side by side'            => [ '((a) && b) || (c && (d))'  , '('  , ')'  , false ] ;
        yield 'opened only'                          => [ '(a'                        , '('  , ')'  , false ] ;
        yield 'closed only'                          => [ 'a)'                        , '('  , ')'  , false ] ;
        yield 'nothing'                              => [ ''                          , '('  , ')'  , false ] ;
        yield 'one closing in a quoted text'         => [ "(a == ')' || b)"           , '('  , ')'  , true  ] ;
        yield 'one closing in a text, two pairs'     => [ "(a == ')') || (b)"         , '('  , ')'  , false ] ;
        yield 'an opening and a closing in texts'    => [ "(a == '(') || (b == ')')"  , '('  , ')'  , false ] ;
        yield 'an escaped quote in a text'           => [ '(a == "\")" || b)'         , '('  , ')'  , true  ] ;
        yield 'an apostrophe that closes nothing'    => [ "(l'eau)"                   , '('  , ')'  , true  ] ;
        yield 'an apostrophe, two pairs'             => [ "(l'eau) (douce)"           , '('  , ')'  , false ] ;
        yield 'more opened than closed'              => [ '((a)'                      , '('  , ')'  , true  ] ;
        yield 'brackets'                             => [ '[a, [b]]'                  , '['  , ']'  , true  ] ;
        yield 'brackets side by side'                => [ '[a], [b]'                  , '['  , ']'  , false ] ;
        yield 'braces'                               => [ '{id:[0-9]{2}}'             , '{'  , '}'  , true  ] ;
        yield 'braces side by side'                  => [ '{a}/{b}'                   , '{'  , '}'  , false ] ;
        yield 'delimiters of several characters'     => [ '/* a */'                   , '/*' , '*/' , true  ] ;
        yield 'several characters, two pairs'        => [ '/* a */ b /* c */'         , '/*' , '*/' , false ] ;
        yield 'one delimiter for both sides'         => [ '"a"'                       , '"'  , '"'  , true  ] ;
        yield 'one delimiter for both, one side'     => [ '"a'                        , '"'  , '"'  , false ] ;
    }

    #[DataProvider( 'expressions' )]
    public function testTellsWhetherTheFirstDelimiterIsClosedByTheLast( string $expression , string $left , string $right , bool $expected ): void
    {
        $this->assertSame( $expected , isEnclosed( $expression , $left , $right ) ) ;
    }

    public function testReadsParenthesesByDefault(): void
    {
        $this->assertTrue ( isEnclosed( '(a || b)'   ) ) ;
        $this->assertFalse( isEnclosed( '(a) || (b)' ) ) ;
    }
}
