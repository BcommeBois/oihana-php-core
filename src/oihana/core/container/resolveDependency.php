<?php

namespace oihana\core\container ;

use Psr\Container\ContainerExceptionInterface;
use Psr\Container\ContainerInterface;
use Psr\Container\NotFoundExceptionInterface;

/**
 * Resolves a dependency definition from a PSR-11 container or returns a default value.
 *
 * This function attempts to retrieve a service or object from a PSR-11 container
 * if a string identifier is provided. An object is returned as it came : an option
 * may hold the object it stands for, or the identifier of its service, and both are
 * read the same way. If the container is null, the dependency is not found, or the
 * input is neither a string nor an object, the provided default value is returned.
 *
 * @param mixed                   $dependency The container entry ID to resolve, or the object itself.
 * @param ContainerInterface|null $container  Optional PSR-11 container to resolve the dependency from.
 * @param mixed                   $default    Value to return if the dependency cannot be resolved.
 *
 * @return mixed Returns the object given, the resolved dependency from the container, or `$default` if not found.
 *
 * @throws ContainerExceptionInterface If an error occurs while retrieving the dependency from the container.
 * @throws NotFoundExceptionInterface  If a string definition is provided but not found in the container.
 *
 * @example
 * ```php
 * $logger = resolveDependency(LoggerInterface::class, $container, new NullLogger());
 *
 * // An option that holds either the object or the identifier of its service.
 * $logger = resolveDependency( $init[ 'logger' ] ?? null , $container ) ;
 * ```
 *
 * @package oihana\core\container
 * @author  Marc Alcaraz (ekameleon)
 * @since   1.1.0
 */
function resolveDependency
(
    mixed               $dependency ,
    ?ContainerInterface $container  = null ,
    mixed               $default    = null
)
:mixed
{
    if( is_object( $dependency ) )
    {
        return $dependency ;
    }

    if( is_string( $dependency ) && $dependency !== '' && $container?->has( $dependency ) )
    {
        return $container->get( $dependency ) ;
    }

    return $default ;
}
