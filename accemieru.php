<?php
/**
 * Plugin Name:       Accemieru
 * Plugin URI:        https://accemieru.jp/
 * Description:       Checks your site against the Japanese web accessibility standard JIS X 8341-3 with Accemieru, and publishes the accessibility policy and the test results with a shortcode that stays up to date.
 * Version:           1.0.1
 * Requires at least: 6.8
 * Requires PHP:      7.4
 * Author:            katzo LLC
 * Author URI:        https://katzo.co.jp/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       accemieru
 *
 * @package Accemieru
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/includes/class-accemieru.php';
require_once __DIR__ . '/includes/class-accemieru-settings.php';

Accemieru::init();
Accemieru_Settings::init();
