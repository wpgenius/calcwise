<?php
/**
 * Unit test bootstrap: loads the plugin's classes without WordPress.
 * WordPress functions are mocked per test with Brain Monkey.
 *
 * @package WPGenius\Kalcy
 */

require_once dirname( __DIR__ ) . '/vendor/autoload.php';

define( 'ABSPATH', __DIR__ . '/' );
define( 'KALCY_VERSION', '0.0.0-test' );
define( 'KALCY_FILE', dirname( __DIR__ ) . '/kalcy-financial-calculators.php' );
define( 'KALCY_DIR_PATH', dirname( __DIR__ ) . '/' );
define( 'KALCY_DIR_URL', 'https://example.test/wp-content/plugins/kalcy-financial-calculators/' );

require_once dirname( __DIR__ ) . '/src/autoload.php';
