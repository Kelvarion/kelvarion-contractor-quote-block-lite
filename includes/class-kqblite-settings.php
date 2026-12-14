<?php
/**
 * Starter templates, saved settings and sanitization.
 *
 * @package Kelvarion_Quote_Lite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Settings store.
 */
class KQBLite_Settings {

	const MAX_SERVICES = 12;

	/** The estimate is shown as a range this many percent either side. */
	const SPREAD = 10;

	/**
	 * The two starter templates. Every price is a sample the owner is told to replace.
	 *
	 * @return array<string, array<string, mixed>>
	 */
	private static function templates() {
		return array(
			'roofing'  => array(
				'label'    => __( 'Roofing', 'kelvarion-contractor-quote-block-lite' ),
				'live'     => 0,
				'min_fee'  => 450,
				'services' => array(
					self::row( __( 'Asphalt shingle replacement', 'kelvarion-contractor-quote-block-lite' ), __( 'sq ft', 'kelvarion-contractor-quote-block-lite' ), 5.25, 2000, 10000 ),
					self::row( __( 'Metal roof installation', 'kelvarion-contractor-quote-block-lite' ), __( 'sq ft', 'kelvarion-contractor-quote-block-lite' ), 11.5, 2000, 10000 ),
					self::row( __( 'Flat roof (TPO)', 'kelvarion-contractor-quote-block-lite' ), __( 'sq ft', 'kelvarion-contractor-quote-block-lite' ), 8, 1500, 20000 ),
					self::row( __( 'Roof repair', 'kelvarion-contractor-quote-block-lite' ), __( 'sq ft', 'kelvarion-contractor-quote-block-lite' ), 12, 100, 1000 ),
				),
			),
			'painting' => array(
				'label'    => __( 'Painting', 'kelvarion-contractor-quote-block-lite' ),
				'live'     => 0,
				'min_fee'  => 350,
				'services' => array(
					self::row( __( 'Interior walls', 'kelvarion-contractor-quote-block-lite' ), __( 'sq ft of floor area', 'kelvarion-contractor-quote-block-lite' ), 3.25, 1500, 8000 ),
					self::row( __( 'Exterior painting', 'kelvarion-contractor-quote-block-lite' ), __( 'sq ft', 'kelvarion-contractor-quote-block-lite' ), 2.75, 2000, 8000 ),
					self::row( __( 'Cabinet refinishing', 'kelvarion-contractor-quote-block-lite' ), __( 'door or drawer', 'kelvarion-contractor-quote-block-lite' ), 110, 25, 80 ),
					self::row( __( 'Deck staining', 'kelvarion-contractor-quote-block-lite' ), __( 'sq ft', 'kelvarion-contractor-quote-block-lite' ), 2.5, 300, 2000 ),
				),
			),
		);
	}

	/**
	 * Build one service row.
	 *
	 * @param string $label Service name.
	 * @param string $unit  Unit of measure.
	 * @param float  $rate  Price per unit.
	 * @param float  $qty   Starting quantity.
	 * @param float  $max   Largest quantity the calculator will price.
	 * @return array<string, mixed>
	 */
	private static function row( $label, $unit, $rate, $qty, $max ) {
		return array(
			'label' => $label,
			'unit'  => $unit,
			'rate'  => $rate,
			'qty'   => $qty,
			'max'   => $max,
		);
	}

	/**
	 * Default settings.
	 *
	 * @return array<string, mixed>
	 */
	public static function defaults() {
		return array(
			'currency'   => '$',
			'decimal'    => '.',
			'phone'      => '',
			'disclaimer' => __( 'Ballpark estimate only, not a binding quote. The final price is confirmed after an on-site review.', 'kelvarion-contractor-quote-block-lite' ),
			'trades'     => self::templates(),
		);
	}

	/**
	 * Saved settings merged over defaults.
	 *
	 * @return array<string, mixed>
	 */
	public static function get() {
		$defaults = self::defaults();
		$saved    = get_option( KQBLITE_OPTION, array() );
		if ( ! is_array( $saved ) ) {
			return $defaults;
		}
		$merged = array_merge( $defaults, array_intersect_key( $saved, $defaults ) );
		$trades = array();
		foreach ( $defaults['trades'] as $key => $template ) {
			$mine  = isset( $saved['trades'][ $key ] ) && is_array( $saved['trades'][ $key ] ) ? $saved['trades'][ $key ] : array();
			$trade = array_merge( $template, $mine );
			if ( empty( $trade['services'] ) || ! is_array( $trade['services'] ) ) {
				$trade['services'] = $template['services'];
				$trade['live']     = 0;
			}
			$trades[ $key ] = $trade;
		}
		$merged['trades'] = $trades;
		return $merged;
	}

	/**
	 * Trim a text value to a maximum length.
	 *
	 * @param mixed $value Raw value.
	 * @param int   $max   Maximum characters.
	 * @return string
	 */
	private static function text( $value, $max ) {
		if ( ! is_scalar( $value ) ) {
			return '';
		}
		return wp_html_excerpt( sanitize_text_field( (string) $value ), $max );
	}

	/**
	 * Parse a number and clamp it, or return the fallback.
	 *
	 * @param mixed  $raw      Raw value.
	 * @param string $decimal  Decimal separator.
	 * @param float  $min      Lowest allowed.
	 * @param float  $max      Highest allowed.
	 * @param float  $fallback Used when the value is not a number.
	 * @return float
	 */
	private static function number( $raw, $decimal, $min, $max, $fallback ) {
		$n = KQBLite_Calculator::parse_number( $raw, $decimal );
		if ( null === $n ) {
			return $fallback;
		}
		return round( min( $max, max( $min, $n ) ), 2 );
	}

	/**
	 * Sanitize callback for register_setting(). Input is already unslashed by core.
	 * Must be idempotent: WordPress runs it twice on the first save.
	 *
	 * @param mixed $input Submitted value.
	 * @return array<string, mixed>
	 */
	public static function sanitize( $input ) {
		$current = self::get();
		if ( ! is_array( $input ) ) {
			return $current;
		}
		$defaults = self::defaults();
		$decimal  = isset( $input['decimal'] ) && ',' === $input['decimal'] ? ',' : '.';

		$out = array(
			'currency'   => self::text( isset( $input['currency'] ) ? $input['currency'] : '$', 5 ),
			'decimal'    => $decimal,
			'phone'      => preg_replace( '/[^0-9+().\- ]/', '', self::text( isset( $input['phone'] ) ? $input['phone'] : '', 30 ) ),
			'disclaimer' => self::text( isset( $input['disclaimer'] ) ? $input['disclaimer'] : '', 300 ),
			'trades'     => array(),
		);

		$dropped = 0;
		foreach ( $defaults['trades'] as $key => $template ) {
			$old = $current['trades'][ $key ];
			$in  = isset( $input['trades'][ $key ] ) && is_array( $input['trades'][ $key ] ) ? $input['trades'][ $key ] : null;
			if ( null === $in ) {
				$out['trades'][ $key ] = $old;
				continue;
			}
			$services = array();
			$rows     = isset( $in['services'] ) && is_array( $in['services'] ) ? $in['services'] : array();
			foreach ( $rows as $row ) {
				if ( ! is_array( $row ) || count( $services ) >= self::MAX_SERVICES ) {
					continue;
				}
				$label = self::text( isset( $row['label'] ) ? $row['label'] : '', 80 );
				if ( '' === $label ) {
					continue;
				}
				$rate = KQBLite_Calculator::parse_number( isset( $row['rate'] ) ? $row['rate'] : null, $decimal );
				if ( null === $rate ) {
					++$dropped;
					continue;
				}
				$max        = self::number( isset( $row['max'] ) ? $row['max'] : null, $decimal, 1, 1000000, 10000 );
				$services[] = array(
					'label' => $label,
					'unit'  => self::text( isset( $row['unit'] ) ? $row['unit'] : '', 40 ),
					'rate'  => round( min( 1000000, $rate ), 2 ),
					'qty'   => self::number( isset( $row['qty'] ) ? $row['qty'] : null, $decimal, 0.01, $max, 1 ),
					'max'   => $max,
				);
			}

			$out['trades'][ $key ] = array(
				'label'    => $template['label'],
				// With no usable row of the owner's own, the sample rows return and stay hidden.
				'live'     => $services && ! empty( $in['live'] ) ? 1 : 0,
				'min_fee'  => self::number( isset( $in['min_fee'] ) ? $in['min_fee'] : null, $decimal, 0, 1000000, $old['min_fee'] ),
				'services' => $services ? $services : $template['services'],
			);
		}

		if ( $dropped && function_exists( 'add_settings_error' ) ) {
			add_settings_error(
				KQBLITE_OPTION,
				'kqblite_rows_dropped',
				/* translators: %d: number of rows. */
				sprintf( __( '%d service row(s) were removed because the price was not a number.', 'kelvarion-contractor-quote-block-lite' ), $dropped )
			);
		}
		return $out;
	}
}
