<?php
/**
 * Removes the settings and the cached statement when the plugin is deleted.
 *
 * @package Accemieru
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_option( 'accemieru' );
delete_transient( 'accemieru_statement' );
delete_transient( 'accemieru_statement_last' );
