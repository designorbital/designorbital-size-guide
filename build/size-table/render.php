<?php
/**
 * Size Table: prints every length in both units; the visitor's choice says
 * which one shows.
 *
 * @package DesignOrbitalSizeGuide
 *
 * @var array    $attributes Block attributes.
 * @var string   $content    Not used.
 * @var WP_Block $block      Block instance.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$dosg_columns = array_values( array_filter( $attributes['columns'], 'is_array' ) );
$dosg_rows    = array_values( array_filter( $attributes['rows'], 'is_array' ) );

if ( ! $dosg_columns || ! $dosg_rows ) {
	return;
}

$dosg_unit       = 'in' === $attributes['unit'] ? 'in' : 'cm';
$dosg_units      = array(
	'cm' => __( 'cm', 'designorbital-size-guide' ),
	'in' => __( 'in', 'designorbital-size-guide' ),
);
$dosg_has_switch = $attributes['showSwitch'] && in_array( true, array_column( $dosg_columns, 'isLength' ), true );
$dosg_shown      = $dosg_has_switch ? $dosg_units : array( $dosg_unit => $dosg_units[ $dosg_unit ] );

// Cells are saved as escaped text.
$dosg_to_text = function ( $value ) {
	return html_entity_decode( wp_strip_all_tags( is_scalar( $value ) ? (string) $value : '' ), ENT_QUOTES, 'UTF-8' );
};

$dosg_context = array(
	'unit' => $dosg_unit,
	'isCm' => 'cm' === $dosg_unit,
	'isIn' => 'in' === $dosg_unit,
);
$dosg_wrapper = get_block_wrapper_attributes( array( 'data-unit' => $dosg_unit ) );

if ( $dosg_has_switch ) {
	$dosg_wrapper .= ' data-wp-interactive="dosg" ' . wp_interactivity_data_wp_context( $dosg_context ) .
		' data-wp-init="callbacks.loadUnit" data-wp-watch="callbacks.syncUnit" data-wp-bind--data-unit="context.unit"';
}
?>
<div <?php echo $dosg_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by core. ?>>
	<?php if ( $dosg_has_switch ) : ?>
		<div class="dosg-units" role="group" aria-label="<?php esc_attr_e( 'Unit', 'designorbital-size-guide' ); ?>">
			<button type="button" data-wp-on--click="actions.showCm" data-wp-bind--aria-pressed="context.isCm" aria-pressed="<?php echo 'cm' === $dosg_unit ? 'true' : 'false'; ?>"><?php echo esc_html( $dosg_units['cm'] ); ?></button>
			<button type="button" data-wp-on--click="actions.showIn" data-wp-bind--aria-pressed="context.isIn" aria-pressed="<?php echo 'in' === $dosg_unit ? 'true' : 'false'; ?>"><?php echo esc_html( $dosg_units['in'] ); ?></button>
		</div>
	<?php endif; ?>
	<div class="dosg-table" role="region" tabindex="0" aria-label="<?php esc_attr_e( 'Size table', 'designorbital-size-guide' ); ?>">
		<table>
			<thead>
				<tr>
					<?php foreach ( $dosg_columns as $dosg_column ) : ?>
						<th scope="col">
							<?php
							echo esc_html( $dosg_to_text( $dosg_column['label'] ?? '' ) );

							if ( ! empty( $dosg_column['isLength'] ) ) {
								foreach ( $dosg_shown as $dosg_key => $dosg_label ) {
									printf( ' <span class="dosg-%1$s">(%2$s)</span>', esc_attr( $dosg_key ), esc_html( $dosg_label ) );
								}
							}
							?>
						</th>
					<?php endforeach; ?>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $dosg_rows as $dosg_row ) : ?>
					<tr>
						<?php
						foreach ( $dosg_columns as $dosg_index => $dosg_column ) {
							$dosg_text = $dosg_to_text( $dosg_row[ $dosg_index ] ?? '' );
							$dosg_cell = esc_html( $dosg_text );

							if ( $dosg_has_switch && ! empty( $dosg_column['isLength'] ) && '' !== $dosg_text ) {
								$dosg_cell = '';

								foreach ( array_keys( $dosg_units ) as $dosg_key ) {
									$dosg_cell .= sprintf(
										'<span class="dosg-%1$s">%2$s</span>',
										esc_attr( $dosg_key ),
										esc_html( $dosg_key === $dosg_unit ? $dosg_text : dosg_convert_lengths( $dosg_text, $dosg_unit ) )
									);
								}
							}

							printf(
								0 === $dosg_index ? '<th scope="row">%s</th>' : '<td>%s</td>',
								$dosg_cell // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
							);
						}
						?>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
</div>
