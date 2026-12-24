<?php

declare(strict_types=1);

namespace oihana\core\strings ;

/**
 * Checks whether a string is between a pair of delimiters : the one it starts with is closed by the one it ends with.
 *
 * `(a) || (b)` starts and ends with a parenthesis without being between them : the first one is closed before the end.
 *
 * - A delimiter in a quoted text closes nothing ({@see splitOutsideQuotes()}). A quote that is never closed, as an
 *   apostrophe, is a character like another.
 * - With the same delimiter on both sides, nothing tells an opening from a closing : only the two ends are read.
 *
 * @param string $expression The string to test.
 * @param string $left       The delimiter that opens (default: `(`).
 * @param string $right      The delimiter that closes (default: `)`).
 *
 * @return bool `true` when the string is between the delimiters.
 *
 * @example
 * ```php
 * isEnclosed( '(a || b)'          ) ; // true
 * isEnclosed( '((a) || (b))'      ) ; // true
 * isEnclosed( '(a) || (b)'        ) ; // false
 * isEnclosed( "(a == ')' || b)"   ) ; // true
 * isEnclosed( '[a], [b]', '[', ']' ) ; // false
 * ```
 *
 * @package oihana\core\strings
 * @author  Marc Alcaraz
 * @since   1.5.0
 *
 * @see between()
 */
function isEnclosed( string $expression , string $left = '(' , string $right = ')' ) :bool
{
    if ( !str_starts_with( $expression , $left ) || !str_ends_with( $expression , $right ) )
    {
        return false ;
    }

    if ( $left === $right || $left === '' || $right === '' )
    {
        return true ;
    }

    $quoted   = true ;
    $segments = splitOutsideQuotes( $expression , $right ) ;

    // The string ends with the delimiter : something left after the last one means that a quote is never closed.
    if ( end( $segments ) !== '' )
    {
        $quoted   = false ;
        $segments = explode( $right , $expression ) ;
    }

    $depth = 0 ;

    // Each segment is followed by a closing : before the final one, the first pair must stay open.
    foreach ( array_slice( $segments , 0 , -2 ) as $segment )
    {
        $opened = $quoted ? count( splitOutsideQuotes( $segment , $left ) ) - 1 : substr_count( $segment , $left ) ;
        $depth += $opened - 1 ;

        if ( $depth < 1 )
        {
            return false ;
        }
    }

    return true ;
}
