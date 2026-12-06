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
	'title'       => __( 'SIP calculator', 'kalcy-financial-calculators' ),
	'description' => __( 'What a fixed monthly investment (SIP) grows to.', 'kalcy-financial-calculators' ),
	'fields'      => array(
		'monthlyAmount' => array(
			'label'   => __( 'Monthly investment', 'kalcy-financial-calculators' ),
			'unit'    => 'money',
			'default' => 25000,
			'min'     => 500,
			'max'     => 1000000,
			'step'    => 500,
		),
		'annualRate'    => array(
			'label'   => __( 'Expected return rate (per year)', 'kalcy-financial-calculators' ),
			'unit'    => 'percent',
			'default' => 12,
			'min'     => 1,
			'max'     => 30,
			'step'    => 0.1,
		),
		'years'         => array(
			'label'   => __( 'Time period', 'kalcy-financial-calculators' ),
			'unit'    => 'years',
			'default' => 10,
			'min'     => 1,
			'max'     => 40,
			'step'    => 1,
		),
	),
	'results'     => array(
		'invested' => array(
			'label' => __( 'Amount invested', 'kalcy-financial-calculators' ),
			'words' => true,
		),
		'returns'  => array(
			'label' => __( 'Estimated returns', 'kalcy-financial-calculators' ),
			'words' => true,
		),
		'total'    => array(
			'label'     => __( 'Total value', 'kalcy-financial-calculators' ),
			'words'     => true,
			'highlight' => true,
		),
	),
	'chart'       => array(
		'label'  => __( 'Amount invested and total value by year', 'kalcy-financial-calculators' ),
		'series' => array(
			'invested' => __( 'Amount invested', 'kalcy-financial-calculators' ),
			'total'    => __( 'Total value', 'kalcy-financial-calculators' ),
		),
	),
);
