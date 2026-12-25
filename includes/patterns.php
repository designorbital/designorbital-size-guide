<?php
/**
 * Ready designs for the Size Guide block, shown by its Choose button and
 * Change design toolbar button, one pattern that shows the block in place, and
 * the ready charts WordPress offers when a new size chart is made.
 *
 * Made only of core blocks and our own, without fonts and colours, so they
 * follow the theme.
 *
 * @package DesignOrbitalSizeGuide
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Returns the markup of a button that opens the popup.
 *
 * @param string $text       Escaped text.
 * @param bool   $is_outline Whether to use the theme's outline button.
 * @return string Block markup.
 */
function dosg_pattern_button( $text, $is_outline = false ) {
	return '<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"tagName":"button"' . ( $is_outline ? ',"className":"is-style-outline"' : '' ) . '} -->
<div class="wp-block-button' . ( $is_outline ? ' is-style-outline' : '' ) . '"><button type="button" class="wp-block-button__link wp-element-button">' . $text . '</button></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->';
}

/**
 * Returns the markup of the Size Guide block.
 *
 * @param string $content    Block markup inside it.
 * @param array  $attributes Block attributes.
 * @return string Block markup.
 */
function dosg_pattern_guide( $content, $attributes = array() ) {
	return get_comment_delimited_block_content( 'designorbital-size-guide/size-guide', $attributes, "\n" . $content . "\n" );
}

/**
 * Returns the designs of the Size Guide block and the pattern in place.
 *
 * @return array[] Patterns keyed by name: `title`, `content` and `width`.
 */
function dosg_get_patterns() {
	$label = esc_html__( 'Size guide', 'designorbital-size-guide' );
	$chart = '<!-- wp:designorbital-size-guide/size-chart /-->';

	return array(
		'link'     => array(
			'title'   => __( 'Size guide: text link with popup', 'designorbital-size-guide' ),
			'content' => dosg_pattern_guide(
				'<!-- wp:group {"style":{"spacing":{"blockGap":"0.4em"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"center"}} -->
<div class="wp-block-group"><!-- wp:icon {"icon":"core/info","style":{"dimensions":{"width":"24px"}}} /-->

' . dosg_pattern_button( esc_html__( 'Find your size', 'designorbital-size-guide' ) ) . '</div>
<!-- /wp:group -->',
				array( 'className' => 'is-style-link' )
			),
		),
		'button'   => array(
			'title'   => __( 'Size guide: button with popup', 'designorbital-size-guide' ),
			'content' => dosg_pattern_guide( dosg_pattern_button( $label, true ) ),
		),
		'card'     => array(
			'title'   => __( 'Size guide: card on the page', 'designorbital-size-guide' ),
			'content' => dosg_pattern_guide(
				'<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">' . $label . '</h3>
<!-- /wp:heading -->

' . $chart,
				array( 'className' => 'is-style-card' )
			),
		),
		'details'  => array(
			'title'   => __( 'Size guide: open and close', 'designorbital-size-guide' ),
			'content' => dosg_pattern_guide(
				'<!-- wp:details -->
<details class="wp-block-details"><summary>' . $label . '</summary>' . $chart . '</details>
<!-- /wp:details -->'
			),
		),
		// Starts with a Group, so the block's design window leaves it out.
		'help-bar' => array(
			'title'   => __( 'Size guide: help bar', 'designorbital-size-guide' ),
			'content' => '<!-- wp:group {"style":{"border":{"radius":"12px","width":"1px"},"spacing":{"blockGap":"1em","padding":{"top":"1em","bottom":"1em","left":"1.25em","right":"1.25em"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group" style="border-width:1px;border-radius:12px;padding-top:1em;padding-right:1.25em;padding-bottom:1em;padding-left:1.25em"><!-- wp:paragraph -->
<p>' . esc_html__( 'Not sure which size to take?', 'designorbital-size-guide' ) . '</p>
<!-- /wp:paragraph -->

' . dosg_pattern_guide( dosg_pattern_button( $label ) ) . '</div>
<!-- /wp:group -->',
			'width'   => 640,
		),
	);
}

/**
 * Returns the texts of the ready charts: what the sizes are, and how to
 * measure.
 *
 * @return array[] Arrays with `intro` and `steps`, keyed by table name.
 */
function dosg_get_chart_texts() {
	$intro = __( 'These are body measurements, not the measurements of the garment. Between two sizes? Take the larger one for a looser fit.', 'designorbital-size-guide' );
	$bust  = array( __( 'Bust', 'designorbital-size-guide' ), __( 'around the fullest part, with the tape level.', 'designorbital-size-guide' ) );
	$chest = array( __( 'Chest', 'designorbital-size-guide' ), __( 'around the fullest part, under the arms.', 'designorbital-size-guide' ) );
	$waist = array( __( 'Waist', 'designorbital-size-guide' ), __( 'around the narrowest part, without pulling the tape tight.', 'designorbital-size-guide' ) );
	$hips  = array( __( 'Hips', 'designorbital-size-guide' ), __( 'around the fullest part, with the feet together.', 'designorbital-size-guide' ) );

	return array(
		'women' => array(
			'intro' => $intro,
			'steps' => array( $bust, $waist, $hips ),
		),
		'men'   => array(
			'intro' => $intro,
			'steps' => array( $chest, $waist ),
		),
		'kids'  => array(
			'intro' => __( 'Choose by height, not by age: children of the same age can be very different. Between two sizes? Take the larger one.', 'designorbital-size-guide' ),
			'steps' => array(
				array( __( 'Height', 'designorbital-size-guide' ), __( 'standing against a wall without shoes, from the floor to the top of the head.', 'designorbital-size-guide' ) ),
			),
		),
		'shoes' => array(
			'intro' => __( 'Measure both feet in the evening and use the longer one. Between two sizes? Take the larger one.', 'designorbital-size-guide' ),
			'steps' => array(
				array( __( 'Foot length', 'designorbital-size-guide' ), __( 'stand on a sheet of paper with the heel against a wall, mark the longest toe and measure from the wall to the mark.', 'designorbital-size-guide' ) ),
			),
		),
	);
}

/**
 * Returns the markup of a ready chart.
 *
 * @param array $table Table: `columns` and `rows`.
 * @param array $texts Texts: `intro` and `steps`.
 * @return string Block markup.
 */
function dosg_get_chart_content( $table, $texts ) {
	$steps = '';
	$block = get_comment_delimited_block_content(
		'designorbital-size-guide/size-table',
		array(
			'columns' => $table['columns'],
			'rows'    => $table['rows'],
		),
		''
	);

	foreach ( $texts['steps'] as $step ) {
		$steps .= '<!-- wp:list-item -->
<li><strong>' . esc_html( $step[0] ) . ':</strong> ' . esc_html( $step[1] ) . '</li>
<!-- /wp:list-item -->';
	}

	return '<!-- wp:paragraph -->
<p>' . esc_html( $texts['intro'] ) . '</p>
<!-- /wp:paragraph -->

' . $block . '

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">' . esc_html__( 'How to measure', 'designorbital-size-guide' ) . '</h3>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list">' . $steps . '</ul>
<!-- /wp:list -->';
}

/**
 * Registers the pattern category, the designs and the ready charts.
 */
function dosg_register_patterns() {
	register_block_pattern_category(
		'dosg-designs',
		array( 'label' => __( 'Size Guide', 'designorbital-size-guide' ) )
	);

	/**
	 * Filters the Size Guide patterns.
	 *
	 * Other code can add designs.
	 *
	 * @param array[] $patterns Patterns keyed by name: `title`, `content` and `width`,
	 *                          the width of its preview in pixels (480 when left out).
	 */
	$patterns = apply_filters( 'dosg_patterns', dosg_get_patterns() );

	foreach ( $patterns as $name => $pattern ) {
		register_block_pattern(
			'designorbital-size-guide/' . $name,
			array(
				'title'         => $pattern['title'],
				'content'       => $pattern['content'],
				'categories'    => array( 'dosg-designs' ),
				'blockTypes'    => array( 'designorbital-size-guide/size-guide' ),
				// The designs are small: a narrow preview keeps them readable.
				'viewportWidth' => $pattern['width'] ?? 480,
			)
		);
	}

	$texts = dosg_get_chart_texts();

	foreach ( dosg_get_ready_tables() as $name => $table ) {
		register_block_pattern(
			'designorbital-size-guide/chart-' . $name,
			array(
				/* translators: %s: name of the chart, such as "Women". */
				'title'         => sprintf( __( 'Size chart: %s', 'designorbital-size-guide' ), $table['title'] ),
				'content'       => dosg_get_chart_content( $table, $texts[ $name ] ),
				'categories'    => array( 'dosg-designs' ),
				// WordPress offers these when a new chart is made.
				'blockTypes'    => array( 'core/post-content' ),
				'postTypes'     => array( DOSG_CHART ),
				'viewportWidth' => 720,
			)
		);
	}
}
add_action( 'init', 'dosg_register_patterns' );
