<?php
/**
 * Time-based goal calculator: what a goal will cost after inflation, and the
 * monthly investment needed on top of the savings already put aside.
 *
 * Field keys are the inputs of the library's goal() function.
 *
 * @package WPGenius\CalcWise
 */

defined( 'ABSPATH' ) || exit;

return array(
	'order'       => 40,
	'title'       => __( 'Goal calculator', 'kalcy-financial-calculators' ),
	'description' => __( 'The monthly investment needed to reach a goal by a chosen year.', 'kalcy-financial-calculators' ),
	'fields'      => array(
		'presentCost'    => array(
			'label'   => __( 'Cost of the goal today', 'kalcy-financial-calculators' ),
			'unit'    => 'money',
			'default' => 1000000,
			'min'     => 10000,
			'max'     => 100000000,
			'step'    => 10000,
		),
		'currentSavings' => array(
			'label'   => __( 'Savings already put aside', 'kalcy-financial-calculators' ),
			'unit'    => 'money',
			'default' => 100000,
			'min'     => 0,
			'max'     => 100000000,
			'step'    => 10000,
		),
		'inflationRate'  => array(
			'label'   => __( 'Inflation (per year)', 'kalcy-financial-calculators' ),
			'unit'    => 'percent',
			'default' => 6,
			'min'     => 0,
			'max'     => 15,
			'step'    => 0.1,
		),
		'annualRate'     => array(
			'label'   => __( 'Expected return rate (per year)', 'kalcy-financial-calculators' ),
			'unit'    => 'percent',
			'default' => 10,
			'min'     => 1,
			'max'     => 30,
			'step'    => 0.1,
		),
		'years'          => array(
			'label'   => __( 'Years to reach the goal', 'kalcy-financial-calculators' ),
			'unit'    => 'years',
			'default' => 5,
			'min'     => 1,
			'max'     => 40,
			'step'    => 1,
		),
	),
	'results'     => array(
		'targetYear'         => array(
			'label'  => __( 'Goal year', 'kalcy-financial-calculators' ),
			'format' => 'text',
		),
		'futureCost'         => array(
			'label' => __( 'Cost of the goal in that year', 'kalcy-financial-calculators' ),
			'words' => true,
		),
		'savingsFutureValue' => array(
			'label' => __( 'Your savings will grow to', 'kalcy-financial-calculators' ),
		),
		'monthlyInvestment'  => array(
			'label'     => __( 'Invest every month', 'kalcy-financial-calculators' ),
			'words'     => true,
			'highlight' => true,
		),
	),
	'chart'       => array(
		'label'  => __( 'Cost of the goal and what you will have, by year', 'kalcy-financial-calculators' ),
		'series' => array(
			'goalCost' => __( 'Cost of the goal', 'kalcy-financial-calculators' ),
			'total'    => __( 'Savings and investments', 'kalcy-financial-calculators' ),
		),
	),
	'messages'    => array(
		'covered' => __( 'Your savings already cover this goal. No monthly investment is needed.', 'kalcy-financial-calculators' ),
	),
);
