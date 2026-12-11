<?php
/**
 * Remove this plugin's setting when it is deleted. The Pro plugin keeps its own.
 *
 * @package Kelvarion_Quote_Lite
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

if ( is_multisite() ) {
	$kqblite_sites = get_sites(
		array(
			'fields' => 'ids',
			'number' => 0,
		)
	);
	foreach ( $kqblite_sites as $kqblite_site ) {
		switch_to_blog( $kqblite_site );
		delete_option( 'kqblite_settings' );
		restore_current_blog();
	}
} else {
	delete_option( 'kqblite_settings' );
}
