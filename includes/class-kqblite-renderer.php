<?php
/**
 * Block, shortcode, assets and front-end markup.
 *
 * @package Kelvarion_Quote_Lite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Front-end renderer.
 */
class KQBLite_Renderer {

	/**
	 * Hook everything up.
	 *
	 * @return void
	 */
	public static function register_hooks() {
		add_action( 'init', array( __CLASS__, 'register' ) );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue_for_shortcode' ) );
		add_action( 'enqueue_block_editor_assets', array( __CLASS__, 'editor_data' ) );
	}

	/**
	 * The Pro plugin uses the same block and shortcode, so Lite steps aside when it is active.
	 * Only reliable from "init" onwards: Lite loads before Pro.
	 *
	 * @return bool
	 */
	public static function pro_is_active() {
		return defined( 'KQB_VERSION' );
	}

	/**
	 * Register assets, shortcode and block.
	 *
	 * @return void
	 */
	public static function register() {
		if ( self::pro_is_active() ) {
			return;
		}
		wp_register_style( 'kqblite-quote', plugins_url( 'assets/css/quote.css', KQBLITE_FILE ), array(), KQBLITE_VERSION );
		wp_register_script( 'kqblite-quote', plugins_url( 'assets/js/quote.js', KQBLITE_FILE ), array(), KQBLITE_VERSION, true );

		wp_register_script(
			'kqblite-quote-editor',
			plugins_url( 'block/editor.js', KQBLITE_FILE ),
			array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-server-side-render', 'wp-i18n' ),
			KQBLITE_VERSION,
			true
		);
		wp_set_script_translations( 'kqblite-quote-editor', 'kelvarion-contractor-quote-block-lite' );

		add_shortcode( 'kelvarion_quote', array( __CLASS__, 'shortcode' ) );
		register_block_type( dirname( KQBLITE_FILE ) . '/block', array( 'render_callback' => array( __CLASS__, 'block' ) ) );
	}

	/**
	 * Print the stylesheet in the head when the page content uses the shortcode.
	 *
	 * @return void
	 */
	public static function enqueue_for_shortcode() {
		$post = is_singular() ? get_post() : null;
		if ( ! self::pro_is_active() && $post && has_shortcode( $post->post_content, 'kelvarion_quote' ) ) {
			wp_enqueue_style( 'kqblite-quote' );
		}
	}

	/**
	 * Hand the trade list to the block editor.
	 *
	 * @return void
	 */
	public static function editor_data() {
		if ( self::pro_is_active() ) {
			return;
		}
		$options = array();
		foreach ( KQBLite_Settings::get()['trades'] as $key => $trade ) {
			$options[] = array(
				'value' => $key,
				'label' => $trade['label'],
			);
		}
		wp_add_inline_script(
			'kqblite-quote-editor',
			'window.kqbliteTrades = ' . wp_json_encode( $options, JSON_HEX_TAG | JSON_HEX_AMP ) . ';',
			'before'
		);
	}

	/**
	 * Shortcode: [kelvarion_quote trade="roofing" title="..."].
	 *
	 * @param array<string, string>|string $atts Attributes.
	 * @return string
	 */
	public static function shortcode( $atts ) {
		$atts = shortcode_atts(
			array(
				'trade' => 'roofing',
				'title' => '',
			),
			$atts,
			'kelvarion_quote'
		);
		return self::render( $atts['trade'], $atts['title'] );
	}

	/**
	 * Block render callback.
	 *
	 * @param array<string, mixed> $attributes Block attributes.
	 * @return string
	 */
	public static function block( $attributes ) {
		return self::render(
			isset( $attributes['trade'] ) ? $attributes['trade'] : 'roofing',
			isset( $attributes['title'] ) ? $attributes['title'] : ''
		);
	}

	/**
	 * Write square brackets as character references in the finished HTML, so a later do_shortcode() pass over the page cannot run a
	 * shortcode that a title, note or price text happens to contain. Browsers, and data attributes read by the scripts, see the same text.
	 * The form with the zero matters: WordPress turns "&#91;" back into a bracket at the end of its own pass, so a second pass would run it.
	 *
	 * @param string $html Finished markup.
	 * @return string
	 */
	private static function protect( $html ) {
		return str_replace( array( '[', ']' ), array( '&#091;', '&#093;' ), $html );
	}

	/**
	 * A trade this plugin does not have: nothing for visitors, a note for people who can edit the page.
	 *
	 * @param string $asked The trade as written in the block or shortcode.
	 * @return string
	 */
	private static function unknown_trade( $asked ) {
		if ( ! current_user_can( 'edit_posts' ) ) {
			return '';
		}
		wp_enqueue_style( 'kqblite-quote' );
		/* translators: %s: the trade as written in the shortcode. */
		$note = sprintf( __( 'Visitors see nothing here: there is no trade called “%s”. Use roofing or painting.', 'kelvarion-contractor-quote-block-lite' ), $asked );
		return self::protect( '<div class="kqblite"><p class="kqblite__admin-note">' . esc_html( $note ) . '</p></div>' );
	}

	/**
	 * Render one calculator. Visitors see nothing until the owner has switched the trade on.
	 *
	 * @param mixed $trade_key Trade slug.
	 * @param mixed $title     Heading override.
	 * @return string
	 */
	public static function render( $trade_key, $title ) {
		$settings  = KQBLite_Settings::get();
		$asked     = is_string( $trade_key ) ? trim( $trade_key ) : '';
		$trade_key = '' === $asked ? 'roofing' : sanitize_key( $asked );
		if ( ! isset( $settings['trades'][ $trade_key ] ) ) {
			return self::unknown_trade( $asked );
		}
		$trade = $settings['trades'][ $trade_key ];
		if ( ! $trade['live'] && ! current_user_can( 'edit_posts' ) ) {
			return '';
		}

		$decimal = $settings['decimal'];
		$first   = $trade['services'][0];
		$range   = KQBLite_Calculator::estimate( $first['qty'], $first['rate'], $trade['min_fee'], 1, KQBLite_Settings::SPREAD );
		$price   = $range ? KQBLite_Calculator::format_range( $range, $settings['currency'], $decimal ) : '—';
		$id      = wp_unique_id( 'kqblite-' );
		if ( ! is_string( $title ) || '' === $title ) {
			/* translators: %s: trade name. */
			$title = sprintf( __( 'Instant %s Estimate', 'kelvarion-contractor-quote-block-lite' ), $trade['label'] );
		}

		$services = array();
		foreach ( $trade['services'] as $service ) {
			$services[] = array(
				'unit' => wp_specialchars_decode( $service['unit'], ENT_QUOTES ),
				'rate' => (float) $service['rate'],
				'qty'  => (float) $service['qty'],
				'max'  => (float) $service['max'],
			);
		}

		$config = array(
			'services' => $services,
			'minFee'   => (float) $trade['min_fee'],
			'spread'   => KQBLite_Settings::SPREAD,
			'currency' => wp_specialchars_decode( $settings['currency'], ENT_QUOTES ),
			'decimal'  => $decimal,
			'i18n'     => array(
				'invalid' => __( 'Enter a quantity above zero, for example 1500.', 'kelvarion-contractor-quote-block-lite' ),
				'tooBig'  => __( 'That is larger than we price online. Contact us for a custom quote.', 'kelvarion-contractor-quote-block-lite' ),
			),
		);

		wp_enqueue_style( 'kqblite-quote' );
		wp_enqueue_script( 'kqblite-quote' );

		ob_start();
		?>
		<div class="kqblite" id="<?php echo esc_attr( $id ); ?>" data-kqblite="<?php echo esc_attr( wp_json_encode( $config, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ) ); ?>">
		<h3 class="kqblite__title"><?php echo esc_html( $title ); ?></h3>
		<?php if ( ! $trade['live'] ) : ?>
		<p class="kqblite__admin-note">
			<?php
			/* translators: %s: trade name. */
			echo esc_html( sprintf( __( 'Visitors cannot see this yet. Enter your prices and tick “Show to visitors” for %s under Settings → Quote Calculator Lite.', 'kelvarion-contractor-quote-block-lite' ), $trade['label'] ) );
			?>
		</p>
		<?php endif; ?>
		<form class="kqblite__form" method="post" novalidate>
		<label class="kqblite__label" for="<?php echo esc_attr( $id ); ?>-service"><?php esc_html_e( 'Service', 'kelvarion-contractor-quote-block-lite' ); ?></label>
		<select class="kqblite__input" id="<?php echo esc_attr( $id ); ?>-service" name="service">
		<?php foreach ( $trade['services'] as $index => $service ) : ?>
		<option value="<?php echo esc_attr( (string) $index ); ?>"><?php echo esc_html( $service['label'] ); ?></option>
		<?php endforeach; ?>
		</select>
		<label class="kqblite__label" for="<?php echo esc_attr( $id ); ?>-qty"><?php esc_html_e( 'Quantity', 'kelvarion-contractor-quote-block-lite' ); ?> <span class="kqblite__unit">(<?php echo esc_html( $first['unit'] ); ?>)</span></label>
		<input class="kqblite__input" id="<?php echo esc_attr( $id ); ?>-qty" name="qty" type="text" inputmode="decimal" autocomplete="off" value="<?php echo esc_attr( str_replace( '.', $decimal, (string) (float) $first['qty'] ) ); ?>" aria-describedby="<?php echo esc_attr( $id ); ?>-hint">
		<p class="kqblite__hint" id="<?php echo esc_attr( $id ); ?>-hint" role="status"></p>
		<div class="kqblite__result" aria-live="polite">
		<span class="kqblite__result-label"><?php esc_html_e( 'Estimated price range', 'kelvarion-contractor-quote-block-lite' ); ?></span>
		<output class="kqblite__price"><?php echo esc_html( $price ); ?></output>
		</div>
		<?php if ( $settings['disclaimer'] ) : ?>
		<p class="kqblite__fine"><?php echo esc_html( $settings['disclaimer'] ); ?></p>
		<?php endif; ?>
		<noscript><p class="kqblite__fine"><?php esc_html_e( 'Turn on JavaScript to adjust this estimate, or contact us directly.', 'kelvarion-contractor-quote-block-lite' ); ?></p></noscript>
		</form>
		<?php if ( $settings['phone'] ) : ?>
		<p class="kqblite__call"><?php esc_html_e( 'Prefer to talk?', 'kelvarion-contractor-quote-block-lite' ); ?> <a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $settings['phone'] ), array( 'tel' ) ); ?>"><?php echo esc_html( $settings['phone'] ); ?></a></p>
		<?php endif; ?>
		</div>
		<?php
		// Newlines are removed so no later content filter can inject paragraphs into the form.
		return self::protect( trim( preg_replace( '/\s*\n\s*/', ' ', ob_get_clean() ) ) );
	}
}
