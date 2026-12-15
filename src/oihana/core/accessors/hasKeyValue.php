<?php

declare(strict_types=1);

namespace oihana\core\accessors ;

use Exception;
use InvalidArgumentException;

/**
 * Checks whether a given key or property exists in an array or object, including nested paths.
 *
 * This helper determines if the specified key exists in the given document (array or object),
 * supporting **nested keys** using a separator (default is '.').
 *
 * Unlike `isset()`, this function considers keys with `null` values as existing.
 * That means a key exists if it is present in the array/object, even if its value is `null`.
 *
 * It can optionally force the document type (array or object) via the `$isArray` parameter.
 *
 * If any part of the path does not exist, `false` is returned. The key itself — the last segment
 * of a path — is looked up without the `__get()` or `__isset()` magic methods : a magic property
 * is not reported as existing. The steps before it are walked with {@see resolveParentPath()},
 * which reads them like {@see getKeyValue()} does.
 *
 * Checking never changes the document : nothing is created along the path, and an uninitialized
 * typed property on the way gives `false` instead of an error.
 *
 * @param array<array-key, mixed>|object $document   The document (array or object) to inspect.
 * @param string       $key        The key or property path to check. Supports nesting with separator.
 * @param non-empty-string $separator Separator used for nested paths. Default is '.'.
 * @param bool|null    $isArray    Optional: true if document is an array, false if object, null to auto-detect.
 *
 * @return bool True if the full key path exists, false otherwise.
 *
 * @throws InvalidArgumentException If the document or key is invalid.
 *
 * @package oihana\core\accessors
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.0.0
 *
 * @example
 * ```php
 * $doc = ['name' => 'Alice' , 'empty' => null ];
 * hasKeyValue($doc, 'name'); // true
 * hasKeyValue($doc, 'empty'); // true
 * hasKeyValue($doc, 'age');  // false
 * ```
 *
 * ```php
 * $doc = ['user' => ['name' => 'Alice']];
 * hasKeyValue($doc, 'user.name'); // true
 * hasKeyValue($doc, 'user.age');  // false
 * ```
 *
 * ```php
 * $doc = (object)['user' => (object)['name' => 'Alice']];
 * hasKeyValue($doc, 'user.name'); // true
 * hasKeyValue($doc, 'user.age');  // false
 * ```
 *
 * ```php
 * $doc = [];
 * hasKeyValue($doc, 'config.debug.enabled'); // false
 * ```
 *
 * ```php
 * $doc = (object)[];
 * hasKeyValue($doc, 'meta.version.major'); // false
 * ```
 */
function hasKeyValue
(
    array|object $document ,
          string $key ,
          string $separator = '.'  ,
           ?bool $isArray   = null
)
:bool
{
    $isArray = assertDocumentKeyValid( $document , $key , $separator , $isArray ) ;

    if ( !str_contains( $key , $separator ) )
    {
        if ( is_array( $document ) )
        {
            return array_key_exists( $key , $document ) ;
        }

        return property_exists( $document , $key ) ;
    }

    try
    {
        $keys    = explode( $separator , $key ) ;
        $parent  = resolveParentPath( $document , $keys ) ;
        $lastKey = end( $keys ) ;

        if ( $parent === null )
        {
            return false ;
        }

        if ( is_array( $parent ) )
        {
            return array_key_exists( $lastKey , $parent ) ;
        }
        else
        {
            return property_exists( $parent , $lastKey ) ;
        }
    }
    // defensive: resolveReferencePath does not throw on valid input
    // @codeCoverageIgnoreStart
    catch ( Exception $e )
    {
        return false;
    }
    // @codeCoverageIgnoreEnd
}