<?php
/**
 * Plugin Name:       Kalcy – Financial Calculators
 * Plugin URI:        https://github.com/wpgenius/kalcy-financial-calculators
 * Description:       SIP, lump sum, SWP, goal and EMI calculators with live results and charts. Add them with a block or a shortcode.
 * Version:           1.1.7
 * Requires at least: 6.6
 * Requires PHP:      7.4
 * Author:            Team WPGenius
 * Author URI:        https://wpgenius.in
 * License:           GPL-3.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-3.0.html
 * Text Domain:       kalcy-financial-calculators
 * Domain Path:       /languages
 *
 * @package WPGenius\Kalcy
 */

defined( 'ABSPATH' ) || exit;

// The release workflow keeps KALCY_VERSION in sync with the Version header.
define( 'KALCY_VERSION', '1.1.7' );
define( 'KALCY_FILE', __FILE__ );
define( 'KALCY_DIR_PATH', plugin_dir_path( __FILE__ ) );
define( 'KALCY_DIR_URL', plugin_dir_url( __FILE__ ) );

// Loads WPGenius\Kalcy\* classes from src/. No Composer needed at runtime.
require_once KALCY_DIR_PATH . 'src/autoload.php';

register_activation_hook( __FILE__, array( 'WPGenius\Kalcy\Installer', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'WPGenius\Kalcy\Installer', 'deactivate' ) );
// Cleanup when the plugin is deleted lives in uninstall.php.

add_action( 'plugins_loaded', array( 'WPGenius\Kalcy\Plugin', 'boot' ) );
