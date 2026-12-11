<?php
/**
 * Number parsing and estimate math. Mirrored in assets/js/quote.js; the test suite compares the two.
 *
 * @package Kelvarion_Quote_Lite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Pure functions: no WordPress calls.
 */
class KQBLite_Calculator {

	const MAX_VALUE = 1000000000;

	/**
	 * Parse a human-typed non-negative number. Returns null for anything doubtful.
	 *
	 * @param mixed  $raw     Input value.
	 * @param string $decimal Site decimal separator, "." or ",".
	 * @return float|null
	 */
	public static function parse_number( $raw, $decimal = '.' ) {
		if ( is_int( $raw ) || is_float( $raw ) ) {
			return ( is_finite( $raw ) && $raw >= 0 && $raw <= self::MAX_VALUE ) ? (float) $raw : null;
		}
		if ( ! is_string( $raw ) || strlen( $raw ) > 24 ) {
			return null;
		}
		$s = preg_replace( '/^[\s\x{00A0}\x{202F}]+|[\s\x{00A0}\x{202F}]+$/u', '', $raw );
		if ( null === $s ) {
			return null;
		}
		// Spaces are accepted only as thousands grouping: "2 500".
		$s = preg_replace( '/(?<=[0-9])[ \x{00A0}\x{202F}](?=[0-9]{3}(?![0-9]))/u', '', $s );
		if ( ! preg_match( '/^[0-9.,]+$/D', $s ) || ! preg_match( '/[0-9]/', $s ) ) {
			return null;
		}

		$dots   = substr_count( $s, '.' );
		$commas = substr_count( $s, ',' );

		if ( $dots && $commas ) {
			$dec   = strrpos( $s, '.' ) > strrpos( $s, ',' ) ? '.' : ',';
			$group = '.' === $dec ? ',' : '.';
			$g     = preg_quote( $group, '/' );
			$d     = preg_quote( $dec, '/' );
			if ( ! preg_match( '/^[0-9]{1,3}(' . $g . '[0-9]{3})+' . $d . '[0-9]*$/D', $s ) ) {
				return null;
			}
			$s = str_replace( array( $group, $dec ), array( '', '.' ), $s );
		} elseif ( $dots || $commas ) {
			$sep = $dots ? '.' : ',';
			$q   = preg_quote( $sep, '/' );
			if ( $dots + $commas > 1 ) {
				if ( ! preg_match( '/^[0-9]{1,3}(' . $q . '[0-9]{3})+$/D', $s ) ) {
					return null;
				}
				$s = str_replace( $sep, '', $s );
			} elseif ( $sep !== $decimal && preg_match( '/^[1-9][0-9]{0,2}' . $q . '[0-9]{3}$/D', $s ) ) {
				$s = str_replace( $sep, '', $s );
			} else {
				$s = str_replace( $sep, '.', $s );
			}
		}

		$value = (float) $s;
		return ( is_finite( $value ) && $value <= self::MAX_VALUE ) ? $value : null;
	}

	/**
	 * Round half up, identical to JavaScript Math.round for non-negative values.
	 *
	 * @param float $x Value.
	 * @return float
	 */
	private static function half_up( $x ) {
		return floor( $x + 0.5 );
	}

	/**
	 * Price range in whole currency units.
	 *
	 * The minimum job fee applies before the urgency multiplier, and the low end never drops below it.
	 *
	 * @param float $qty        Quantity, above zero.
	 * @param float $rate       Price per unit.
	 * @param float $min_fee    Minimum job fee.
	 * @param float $multiplier Urgency multiplier.
	 * @param int   $spread     Plus or minus percentage.
	 * @return array{low:int, high:int}|null
	 */
	public static function estimate( $qty, $rate, $min_fee, $multiplier, $spread ) {
		foreach ( array( $qty, $rate, $min_fee, $multiplier, $spread ) as $n ) {
			if ( ! is_numeric( $n ) || ! is_finite( (float) $n ) || $n < 0 ) {
				return null;
			}
		}
		$qty  = self::half_up( $qty * 100 ) / 100;
		$rate = self::half_up( $rate * 100 ) / 100;
		if ( $qty <= 0 ) {
			return null;
		}
		$floor = self::half_up( $min_fee * 100 );
		$total = self::half_up( max( self::half_up( $qty * $rate * 100 ), $floor ) * $multiplier );
		$low   = max( self::half_up( $floor * $multiplier ), self::half_up( $total * ( 100 - $spread ) / 100 ) );
		$high  = max( $low, self::half_up( $total * ( 100 + $spread ) / 100 ) );
		if ( ! is_finite( $high ) || $high / 100 > 1.0e12 ) {
			return null;
		}
		return array(
			'low'  => (int) self::half_up( $low / 100 ),
			'high' => (int) self::half_up( $high / 100 ),
		);
	}

	/**
	 * Format a price range for display.
	 *
	 * @param array{low:int, high:int} $range    Estimate.
	 * @param string                   $currency Currency symbol.
	 * @param string                   $decimal  Site decimal separator; grouping uses the other one.
	 * @return string
	 */
	public static function format_range( array $range, $currency, $decimal ) {
		$group = ',' === $decimal ? '.' : ',';
		$low   = $currency . number_format( $range['low'], 0, $decimal, $group );
		$high  = $currency . number_format( $range['high'], 0, $decimal, $group );
		return $range['low'] === $range['high'] ? $low : $low . ' – ' . $high;
	}
}
