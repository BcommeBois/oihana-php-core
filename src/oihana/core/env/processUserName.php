<?php

namespace oihana\core\env ;

/**
 * Returns the name of the system account the current process runs as — the effective user, e.g. `www-data` under a
 * web server, or the account that launched a console command.
 *
 * Useful to say who did something when no authenticated user is at hand : the trace of a console command, the author
 * of a file written by a scheduled job.
 *
 * Reads the effective user id (`posix_geteuid()`), then its entry in the account database (`posix_getpwuid()`).
 * Gives `null` when the `posix` extension is missing (Windows, a stripped build), or when the id has no account —
 * a container running under an id unknown to its `/etc/passwd`.
 *
 * @return string|null The name of the account, or `null` when it cannot be known.
 *
 * @example
 * ```php
 * use function oihana\core\env\processUserName ;
 *
 * echo processUserName() ; // 'deploy' — the account that ran `php console.php …`
 * ```
 *
 * @package oihana\core\env
 * @author  Marc Alcaraz
 * @since   1.5.0
 */
function processUserName() :?string
{
    if ( !function_exists( 'posix_geteuid' ) || !function_exists( 'posix_getpwuid' ) )
    {
        return null ;
    }

    $account = posix_getpwuid( posix_geteuid() ) ;
    $name    = is_array( $account ) ? $account[ 'name' ] : null ;

    return is_string( $name ) && $name !== '' ? $name : null ;
}
