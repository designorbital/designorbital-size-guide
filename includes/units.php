<?php
/**
 * Centimeters and inches.
 *
 * @package DesignOrbitalSizeGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Writes the lengths in a table cell in the other unit: "86–90" in centimeters
 * becomes "33.9–35.4" in inches.
 *
 * Understands whole numbers, "24.5", "24,5", "34½", "34 1/2" and "3/4". Text around
 * the numbers stays; a unit typed after a number is left out, because it would
 * be the wrong one.
 *
 * @param string $text Cell text.
 * @param string $from Unit of the text: `cm` or `in`.
 * @return string Text in the other unit.
 */
function dosg_convert_lengths( $text, $from ) {
	$fraction = '([1-9]\d?)\/(2|4|8|16)(?!\d)';
	$number   = $fraction . '|([½¼¾])|(\d+)(?:[.,](\d+)|\s?([½¼¾])|\s+' . $fraction . ')?';
	$unit     = '(?:\s*(?:cm|inches|inch|in)\b\.?|\s*["″”])?';
	$signs    = array(
		'½' => 0.5,
		'¼' => 0.25,
		'¾' => 0.75,
	);

	$converted = preg_replace_callback(
		'/(?:' . $number . ')' . $unit . '/iu',
		function ( $found ) use ( $from, $signs ) {
			$found  = array_pad( $found, 9, '' );
			$value  = (float) ( (int) $found[4] . '.' . ( '' === $found[5] ? '0' : $found[5] ) );
			$value += ( $signs[ $found[3] ] ?? 0 ) + ( $signs[ $found[6] ] ?? 0 );
			$value += $found[2] ? (int) $found[1] / (int) $found[2] : 0;
			$value += $found[8] ? (int) $found[7] / (int) $found[8] : 0;
			$value  = round( 'cm' === $from ? $value / 2.54 : $value * 2.54, 1 );

			return number_format_i18n( $value, floor( $value ) === $value ? 0 : 1 );
		},
		$text
	);

	// Null for text that is not valid UTF-8.
	return $converted ?? $text;
}
