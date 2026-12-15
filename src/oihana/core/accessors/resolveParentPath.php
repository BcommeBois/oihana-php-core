<?php

declare(strict_types=1);

namespace oihana\core\accessors;

/**
 * Finds the container that holds the last segment of a key path, **without writing anything**.
 *
 * The reading counterpart of {@see resolveReferencePath()}. That one prepares a write : it takes
 * a reference and creates every missing step on its way, an empty array or `stdClass` — which is
 * what a write needs and what a read must never do. Reading `user.name` on a document without a
 * `user` would leave one behind, replace a `user` holding a string, or fail outright on a typed
 * property that cannot hold the step it creates.
 *
 * This one only looks. Each step is read in the container it meets — an array by its key, an
 * object by its property —, so arrays and objects can be mixed along the path. A step is read the
 * way {@see getKeyValue()} reads a flat key, with `??` : a property served by `__get()` is
 * followed, a missing one is not an error.
 *
 * It returns `null` as soon as a step is missing, holds `null`, is an uninitialized typed property,
 * or holds anything but an array or an object : the path does not lead anywhere, and the caller
 * answers with its default. The last segment is not looked at — what "present" means for it is the
 * caller's own rule.
 *
 * An array is returned as a **copy** : fit for reading, not for writing back.
 *
 * @param array<array-key, mixed>|object $document The document to walk through.
 * @param array<int, string>             $keys     The path, as segments (e.g. `[ 'user' , 'address' , 'city' ]`).
 *
 * @return array<array-key, mixed>|object|null The container of the last segment, or null when the path breaks before it.
 *
 * @package oihana\core\accessors
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.4.0
 *
 * @example
 * ```php
 * $doc = (object) [ 'user' => [ 'address' => (object) [ 'city' => 'Lyon' ] ] ] ;
 *
 * resolveParentPath( $doc , [ 'user' , 'address' , 'city' ] ) ; // (object) [ 'city' => 'Lyon' ]
 * resolveParentPath( $doc , [ 'user' , 'phone'   , 'home' ] ) ; // null
 * resolveParentPath( $doc , [ 'name' ] )                     ; // $doc itself
 * ```
 *
 * ```php
 * $doc = (object) [ 'user' => 'Alice' ] ;
 *
 * resolveParentPath( $doc , [ 'user' , 'name' ] ) ; // null — and $doc still holds 'Alice'
 * ```
 *
 * @see resolveReferencePath() To walk a path in order to write at its end.
 */
function resolveParentPath( array|object $document , array $keys ) :array|object|null
{
    $current = $document ;
    $length  = count( $keys ) - 1 ;

    for ( $i = 0 ; $i < $length ; $i++ )
    {
        $segment = $keys[ $i ] ;

        $current = is_array( $current )
                 ? ( $current[ $segment ] ?? null )
                 : ( $current->{ $segment } ?? null ) ;

        if ( !is_array( $current ) && !is_object( $current ) )
        {
            return null ;
        }
    }

    return $current ;
}
