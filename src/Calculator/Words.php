<?php
/**
 * Translated number words and short units for the calculator scripts.
 *
 * The financial-calculators library writes amounts in words ("Twenty Five
 * Lakh") and short chart labels ("2.5L") in English. These give it the site
 * language instead. Each method returns null while nothing is translated, so
 * English pages don't carry the extra settings.
 *
 * @package WPGenius\CalcWise
 */

namespace WPGenius\CalcWise\Calculator;

defined( 'ABSPATH' ) || exit;

/**
 * Number words for amountInWords() and units for short numbers.
 */
class Words {

	/**
	 * The library's English words, in its `words` option shape.
	 */
	const ENGLISH = array(
		'ones'          => array( '', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten', 'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen' ),
		'tens'          => array( '', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety' ),
		'hundred'       => 'Hundred',
		'and'           => 'and',
		'zero'          => 'Zero',
		'minus'         => 'Minus',
		'indian'        => array(
			'thousand' => 'Thousand',
			'lakh'     => 'Lakh',
			'crore'    => 'Crore',
		),
		'international' => array( '', 'Thousand', 'Million', 'Billion', 'Trillion', 'Quadrillion', 'Quintillion', 'Sextillion', 'Septillion', 'Octillion', 'Nonillion', 'Decillion' ),
	);

	/**
	 * The library's English short units, keyed by unit.
	 */
	const ENGLISH_UNITS = array(
		'K'  => 'K',
		'L'  => 'L',
		'Cr' => 'Cr',
		'M'  => 'M',
		'B'  => 'B',
		'T'  => 'T',
	);

	/**
	 * Number words in the site language, for amountInWords( value, { words } ).
	 *
	 * @return array<string, mixed>|null Null when they are still English.
	 */
	public static function number_words() {
		$words = array(
			'ones'          => array(
				'',
				_x( 'One', 'number in words', 'wpgenius-financial-calculators' ),
				_x( 'Two', 'number in words', 'wpgenius-financial-calculators' ),
				_x( 'Three', 'number in words', 'wpgenius-financial-calculators' ),
				_x( 'Four', 'number in words', 'wpgenius-financial-calculators' ),
				_x( 'Five', 'number in words', 'wpgenius-financial-calculators' ),
				_x( 'Six', 'number in words', 'wpgenius-financial-calculators' ),
				_x( 'Seven', 'number in words', 'wpgenius-financial-calculators' ),
				_x( 'Eight', 'number in words', 'wpgenius-financial-calculators' ),
				_x( 'Nine', 'number in words', 'wpgenius-financial-calculators' ),
				_x( 'Ten', 'number in words', 'wpgenius-financial-calculators' ),
				_x( 'Eleven', 'number in words', 'wpgenius-financial-calculators' ),
				_x( 'Twelve', 'number in words', 'wpgenius-financial-calculators' ),
				_x( 'Thirteen', 'number in words', 'wpgenius-financial-calculators' ),
				_x( 'Fourteen', 'number in words', 'wpgenius-financial-calculators' ),
				_x( 'Fifteen', 'number in words', 'wpgenius-financial-calculators' ),
				_x( 'Sixteen', 'number in words', 'wpgenius-financial-calculators' ),
				_x( 'Seventeen', 'number in words', 'wpgenius-financial-calculators' ),
				_x( 'Eighteen', 'number in words', 'wpgenius-financial-calculators' ),
				_x( 'Nineteen', 'number in words', 'wpgenius-financial-calculators' ),
			),
			'tens'          => array(
				'',
				'',
				_x( 'Twenty', 'number in words', 'wpgenius-financial-calculators' ),
				_x( 'Thirty', 'number in words', 'wpgenius-financial-calculators' ),
				_x( 'Forty', 'number in words', 'wpgenius-financial-calculators' ),
				_x( 'Fifty', 'number in words', 'wpgenius-financial-calculators' ),
				_x( 'Sixty', 'number in words', 'wpgenius-financial-calculators' ),
				_x( 'Seventy', 'number in words', 'wpgenius-financial-calculators' ),
				_x( 'Eighty', 'number in words', 'wpgenius-financial-calculators' ),
				_x( 'Ninety', 'number in words', 'wpgenius-financial-calculators' ),
			),
			'hundred'       => _x( 'Hundred', 'number in words', 'wpgenius-financial-calculators' ),
			/* translators: Joins hundreds and the rest, as in "One Hundred and Five". Translate as a single space if your language has no such word. */
			'and'           => _x( 'and', 'number in words', 'wpgenius-financial-calculators' ),
			'zero'          => _x( 'Zero', 'number in words', 'wpgenius-financial-calculators' ),
			'minus'         => _x( 'Minus', 'number in words', 'wpgenius-financial-calculators' ),
			'indian'        => array(
				'thousand' => _x( 'Thousand', 'number in words', 'wpgenius-financial-calculators' ),
				'lakh'     => _x( 'Lakh', 'number in words, 1,00,000', 'wpgenius-financial-calculators' ),
				'crore'    => _x( 'Crore', 'number in words, 1,00,00,000', 'wpgenius-financial-calculators' ),
			),
			'international' => array(
				'',
				_x( 'Thousand', 'number in words', 'wpgenius-financial-calculators' ),
				_x( 'Million', 'number in words', 'wpgenius-financial-calculators' ),
				_x( 'Billion', 'number in words', 'wpgenius-financial-calculators' ),
				_x( 'Trillion', 'number in words', 'wpgenius-financial-calculators' ),
				_x( 'Quadrillion', 'number in words', 'wpgenius-financial-calculators' ),
				_x( 'Quintillion', 'number in words', 'wpgenius-financial-calculators' ),
				_x( 'Sextillion', 'number in words', 'wpgenius-financial-calculators' ),
				_x( 'Septillion', 'number in words', 'wpgenius-financial-calculators' ),
				_x( 'Octillion', 'number in words', 'wpgenius-financial-calculators' ),
				_x( 'Nonillion', 'number in words', 'wpgenius-financial-calculators' ),
				_x( 'Decillion', 'number in words', 'wpgenius-financial-calculators' ),
			),
		);

		// A word translated as a space means "no word here".
		array_walk_recursive(
			$words,
			static function ( &$word ) {
				$word = trim( $word );
			}
		);

		return self::ENGLISH === $words ? null : $words;
	}

	/**
	 * Short units after a number on the chart axis ("2.5L", "1.2M").
	 *
	 * @return array<string, string>|null Null when they are still English.
	 */
	public static function units() {
		$units = array(
			'K'  => _x( 'K', 'short for thousand, after a number', 'wpgenius-financial-calculators' ),
			'L'  => _x( 'L', 'short for lakh, after a number', 'wpgenius-financial-calculators' ),
			'Cr' => _x( 'Cr', 'short for crore, after a number', 'wpgenius-financial-calculators' ),
			'M'  => _x( 'M', 'short for million, after a number', 'wpgenius-financial-calculators' ),
			'B'  => _x( 'B', 'short for billion, after a number', 'wpgenius-financial-calculators' ),
			'T'  => _x( 'T', 'short for trillion, after a number', 'wpgenius-financial-calculators' ),
		);

		return self::ENGLISH_UNITS === $units ? null : $units;
	}
}
