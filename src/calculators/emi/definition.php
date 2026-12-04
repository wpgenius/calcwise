<?php
/**
 * EMI calculator: the monthly instalment of a loan, with interest reducing
 * every month, and a yearly repayment schedule.
 *
 * Written from scratch. Field keys are the inputs of the library's emi()
 * function.
 *
 * @package WPGenius\CalcWise
 */

defined( 'ABSPATH' ) || exit;

return array(
	'order'       => 50,
	'title'       => __( 'EMI calculator', 'wpgenius-financial-calculators' ),
	'description' => __( 'The monthly instalment (EMI) of a loan, and how much of it is interest.', 'wpgenius-financial-calculators' ),
	'fields'      => array(
		'principal'  => array(
			'label'   => __( 'Loan amount', 'wpgenius-financial-calculators' ),
			'unit'    => 'money',
			'default' => 1000000,
			'min'     => 10000,
			'max'     => 100000000,
			'step'    => 10000,
		),
		'annualRate' => array(
			'label'   => __( 'Interest rate (per year)', 'wpgenius-financial-calculators' ),
			'unit'    => 'percent',
			'default' => 9,
			'min'     => 1,
			'max'     => 30,
			'step'    => 0.05,
		),
		'years'      => array(
			'label'   => __( 'Loan tenure', 'wpgenius-financial-calculators' ),
			'unit'    => 'years',
			'default' => 20,
			'min'     => 1,
			'max'     => 30,
			'step'    => 1,
		),
	),
	'results'     => array(
		'emi'           => array(
			'label'     => __( 'Monthly EMI', 'wpgenius-financial-calculators' ),
			'words'     => true,
			'highlight' => true,
		),
		'principal'     => array(
			'label' => __( 'Principal amount', 'wpgenius-financial-calculators' ),
		),
		'totalInterest' => array(
			'label' => __( 'Total interest', 'wpgenius-financial-calculators' ),
			'words' => true,
		),
		'totalPayment'  => array(
			'label' => __( 'Total amount payable', 'wpgenius-financial-calculators' ),
			'words' => true,
		),
	),
	'chart'       => array(
		'label'  => __( 'Principal and interest in the total amount payable', 'wpgenius-financial-calculators' ),
		'series' => array(
			'principal'     => __( 'Principal', 'wpgenius-financial-calculators' ),
			'totalInterest' => __( 'Interest', 'wpgenius-financial-calculators' ),
		),
	),
	'table'       => array(
		'label'   => __( 'Yearly repayment schedule', 'wpgenius-financial-calculators' ),
		'columns' => array(
			'principalPaid' => __( 'Principal paid', 'wpgenius-financial-calculators' ),
			'interestPaid'  => __( 'Interest paid', 'wpgenius-financial-calculators' ),
			'balance'       => __( 'Balance', 'wpgenius-financial-calculators' ),
		),
	),
);
