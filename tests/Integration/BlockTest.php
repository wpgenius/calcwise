<?php
/**
 * The Kalcy Calculator block in a real WordPress.
 *
 * @package WPGenius\Kalcy
 */

namespace WPGenius\Kalcy\Tests\Integration;

use WPGenius\Kalcy\Assets;
use WPGenius\Kalcy\Blocks\Blocks;

/**
 * Block.
 */
class BlockTest extends \WP_UnitTestCase {

	public function set_up() {
		parent::set_up();
		Assets::register();
	}

	public function test_block_is_registered_with_a_variation_per_calculator() {
		$block = \WP_Block_Type_Registry::get_instance()->get_registered( Blocks::CALCULATOR );

		$this->assertNotNull( $block );
		$names = wp_list_pluck( $block->get_variations(), 'name' );
		foreach ( array( 'sip', 'lumpsum', 'swp', 'goal', 'emi' ) as $type ) {
			$this->assertContains( $type, $names );
		}
	}

	public function test_block_renders_the_calculator_with_its_settings() {
		$html = do_blocks( '<!-- wp:kalcy/calculator {"type":"emi","fields":{"years":{"default":15}}} /-->' );

		$this->assertStringContainsString( 'wp-block-kalcy-calculator', $html );
		$this->assertStringContainsString( 'data-kalcy-type="emi"', $html );
		$this->assertStringContainsString( 'value="15"', $html );
	}

	public function test_block_without_a_type_renders_nothing() {
		$this->assertSame( '', trim( do_blocks( '<!-- wp:kalcy/calculator /-->' ) ) );
	}

	public function test_editor_gets_each_calculator_with_its_fields() {
		$calculators = Blocks::editor_calculators();

		$this->assertArrayHasKey( 'principal', $calculators['emi']['fields'] );
		$this->assertArrayHasKey( 'label', $calculators['emi']['fields']['principal'] );
	}

	public function test_editor_script_loads_kalcy_translations() {
		$block  = \WP_Block_Type_Registry::get_instance()->get_registered( Blocks::CALCULATOR );
		$handle = $block->editor_script_handles[0];

		$this->assertSame( 'kalcy-financial-calculators', wp_scripts()->registered[ $handle ]->textdomain );
	}
}
