<?php
/**
 * Ready size tables, for the starting charts and an empty Size Table block.
 *
 * Women and men: body measurements of the European standard EN 13402-3 (letter
 * codes). Kids: height in the 6 cm steps European sizes are named after, with
 * the usual ages. Shoes: foot lengths and sizes by the formulas of ISO/TS
 * 19407, rounded to half sizes. Real garments differ from brand to brand, so
 * shops are asked to check them.
 *
 * @package DesignOrbitalSizeGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns one column of a table.
 *
 * @param string $label     Heading.
 * @param bool   $is_length Whether it holds lengths, which can be shown in cm and inches.
 * @return array Column.
 */
function dosg_column( $label, $is_length = true ) {
	return array(
		'label'    => $label,
		'isLength' => $is_length,
	);
}

/**
 * Returns the ready tables, in centimeters.
 *
 * @return array[] Tables keyed by name: `title`, `columns` and `rows`.
 */
function dosg_get_ready_tables() {
	$size = dosg_column( __( 'Size', 'designorbital-size-guide' ), false );

	return array(
		'women' => array(
			'title'   => __( 'Women', 'designorbital-size-guide' ),
			'columns' => array(
				$size,
				dosg_column( __( 'Bust', 'designorbital-size-guide' ) ),
				dosg_column( __( 'Waist', 'designorbital-size-guide' ) ),
				dosg_column( __( 'Hips', 'designorbital-size-guide' ) ),
			),
			'rows'    => array(
				array( 'XS', '74–82', '58–66', '82–90' ),
				array( 'S', '82–90', '66–74', '90–98' ),
				array( 'M', '90–98', '74–82', '98–106' ),
				array( 'L', '98–107', '82–91', '106–115' ),
				array( 'XL', '107–119', '91–103', '115–125' ),
				array( 'XXL', '119–131', '103–115', '125–135' ),
			),
		),
		'men'   => array(
			'title'   => __( 'Men', 'designorbital-size-guide' ),
			'columns' => array(
				$size,
				dosg_column( __( 'Chest', 'designorbital-size-guide' ) ),
				dosg_column( __( 'Waist', 'designorbital-size-guide' ) ),
			),
			'rows'    => array(
				array( 'XS', '78–86', '66–74' ),
				array( 'S', '86–94', '74–82' ),
				array( 'M', '94–102', '82–90' ),
				array( 'L', '102–110', '90–98' ),
				array( 'XL', '110–118', '98–106' ),
				array( 'XXL', '118–129', '106–117' ),
			),
		),
		'kids'  => array(
			'title'   => __( 'Kids', 'designorbital-size-guide' ),
			'columns' => array(
				$size,
				dosg_column( __( 'Age (years)', 'designorbital-size-guide' ), false ),
				dosg_column( __( 'Height', 'designorbital-size-guide' ) ),
			),
			'rows'    => array(
				array( '92', '2', '89–95' ),
				array( '98', '3', '95–101' ),
				array( '104', '4', '101–107' ),
				array( '110', '5', '107–113' ),
				array( '116', '6', '113–119' ),
				array( '122', '7', '119–125' ),
				array( '128', '8', '125–131' ),
				array( '134', '9', '131–137' ),
				array( '140', '10', '137–143' ),
				array( '146', '11', '143–149' ),
				array( '152', '12', '149–155' ),
			),
		),
		'shoes' => array(
			'title'   => __( 'Shoes', 'designorbital-size-guide' ),
			'columns' => array(
				dosg_column( __( 'EU', 'designorbital-size-guide' ), false ),
				dosg_column( __( 'UK', 'designorbital-size-guide' ), false ),
				dosg_column( __( 'US men', 'designorbital-size-guide' ), false ),
				dosg_column( __( 'US women', 'designorbital-size-guide' ), false ),
				dosg_column( __( 'Foot length', 'designorbital-size-guide' ) ),
			),
			'rows'    => array(
				array( '36', '4', '5', '6', '22.7' ),
				array( '37', '4.5', '5.5', '6.5', '23.3' ),
				array( '38', '5.5', '6.5', '7.5', '24' ),
				array( '39', '6', '7', '8', '24.7' ),
				array( '40', '7', '8', '9', '25.3' ),
				array( '41', '7.5', '8.5', '9.5', '26' ),
				array( '42', '8.5', '9.5', '10.5', '26.7' ),
				array( '43', '9.5', '10.5', '11.5', '27.3' ),
				array( '44', '10', '11', '12', '28' ),
				array( '45', '11', '12', '13', '28.7' ),
				array( '46', '11.5', '12.5', '13.5', '29.3' ),
			),
		),
	);
}
