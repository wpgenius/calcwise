<?php
/**
 * SIP calculator: what a fixed monthly investment grows to.
 *
 * Field keys are the inputs of the library's sip() function.
 *
 * @package WPGenius\CalcWise
 */

defined( 'ABSPATH' ) || exit;

return array(
	'order'       => 10,
	'title'       => __( 'SIP calculator', 'wpgenius-financial-calculators' ),
	'description' => __( 'What a fixed monthly investment (SIP) grows to.', 'wpgenius-financial-calculators' ),
	'fields'      => array(
		'monthlyAmount' => array(
			'label'   => __( 'Monthly investment', 'wpgenius-financial-calculators' ),
			'unit'    => 'money',
			'default' => 25000,
			'min'     => 500,
			'max'     => 1000000,
			'step'    => 500,
		),
		'annualRate'    => array(
			'label'   => __( 'Expected return rate (per year)', 'wpgenius-financial-calculators' ),
			'unit'    => 'percent',
			'default' => 12,
			'min'     => 1,
			'max'     => 30,
			'step'    => 0.1,
		),
		'years'         => array(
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
