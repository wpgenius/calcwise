<?php
/**
 * What the pre-submission runtime check exercises in Kalcy. The only file
 * in bin/presubmit/ to edit for this plugin; runtime.php does the rest.
 *
 * Every key is optional. Callbacks run on a clean site with WP_DEBUG, as the
 * administrator, after activation. Callbacks that return text add it to the
 * results line as "key=value" pairs.
 *
 * The check runs as a script, not an admin page request, so is_admin() is
 * false while the plugin loads. Kalcy starts its admin parts only under
 * is_admin() (src/Plugin.php), so 'setup' starts them, or the Dashboard and
 * own-screen checks would see no admin hooks and pass without checking.
 *
 * Run by bin/presubmit/run.sh inside WordPress Playground; not part of the plugin.
 */

$kalcy_types = array_keys( WPGenius\Kalcy\Calculator\Registry::all() );

return array(
	// Option, transient, cron hook and table names start with "kalcy".
	'prefix'           => 'kalcy',

	// Start the admin parts (see above).
	'setup'            => static function () {
		new WPGenius\Kalcy\Admin\Admin();
		new WPGenius\Kalcy\Admin\Settings();
	},

	// Settings → Kalcy, where the admin CSS/JS must load (and only there).
	'own_screen'       => 'settings_page_' . WPGenius\Kalcy\Admin\Settings::PAGE,

	// Every calculator, as a block and as a shortcode.
	'render'           => array_merge(
		array_map(
			static function ( $type ) {
				return '<!-- wp:kalcy/calculator {"type":"' . $type . '","align":"wide"} /-->';
			},
			$kalcy_types
		),
		array_map(
			static function ( $type ) {
				return '[kalcy type="' . $type . '"]';
			},
			$kalcy_types
		)
	),

	// Each one rendered, and only the shown calculators' scripts queued.
	'check_render'     => static function ( $html ) use ( $kalcy_types ) {
		$scripts = array_filter(
			wp_scripts()->queue,
			static function ( $handle ) {
				return 0 === strpos( $handle, 'kalcy' );
			}
		);
		return 'calculators=' . substr_count( $html, 'class="kalcy-calculator ' ) . '/' . ( 2 * count( $kalcy_types ) )
			. ' scripts=' . implode( ',', $scripts );
	},

	// Settings → Kalcy.
	'settings_page'    => static function () {
		$GLOBALS['plugin_page'] = WPGenius\Kalcy\Admin\Settings::PAGE;
		$settings               = new WPGenius\Kalcy\Admin\Settings();
		$settings->register_settings();
		$settings->render_page();
	},

	// Before uninstall: tick "Delete data on uninstall".
	'before_uninstall' => static function () {
		$options                = (array) get_option( 'kalcy_settings', array() );
		$options['delete_data'] = 1;
		update_option( 'kalcy_settings', $options );
	},
);
