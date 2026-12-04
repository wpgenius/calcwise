<?php
/**
 * Lump-sum calculator: what a one-time investment grows to.
 *
 * Field keys are the inputs of the library's lumpsum() function. Returns
 * compound once a year.
 *
 * @package WPGenius\CalcWise
 */

defined( 'ABSPATH' ) || exit;

return array(
	'order'       => 20,
	'title'       => __( 'Lump-sum calculator', 'wpgenius-financial-calculators' ),
	'description' => __( 'What a one-time investment grows to.', 'wpgenius-financial-calculators' ),
	'fields'      => array(
		'amount'     => array(
			'label'   => __( 'Investment amount', 'wpgenius-financial-calculators' ),
			'unit'    => 'money',
			'default' => 100000,
			'min'     => 1000,
			'max'     => 50000000,
			'step'    => 1000,
		),
		'annualRate' => array(
			'label'   => __( 'Expected return rate (per year)', 'wpgenius-financial-calculators' ),
			'unit'    => 'percent',
			'default' => 12,
			'min'     => 1,
			'max'     => 30,
			'step'    => 0.1,
		),
		'years'      => array(
			'label'   => __( 'Time period', 'wpgenius-financial-calculators' ),
			'unit'    => 'years',
			'default' => 10,
			'min'     => 1,
			'max'     => 40,
			'step'    => 1,
		),
	),
	'results'     => array(
		'invested' => array(
			'label' => __( 'Amount invested', 'wpgenius-financial-calculators' ),
			'words' => true,
		),
		'returns'  => array(
			'label' => __( 'Estimated returns', 'wpgenius-financial-calculators' ),
			'words' => true,
		),
		'total'    => array(
			'label'     => __( 'Total value', 'wpgenius-financial-calculators' ),
			'words'     => true,
			'highlight' => true,
		),
	),
	'chart'       => array(
		'label'  => __( 'Amount invested and total value by year', 'wpgenius-financial-calculators' ),
		'series' => array(
			'invested' => __( 'Amount invested', 'wpgenius-financial-calculators' ),
			'total'    => __( 'Total value', 'wpgenius-financial-calculators' ),
		),
	),
);
