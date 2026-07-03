<?php
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

global $wpdb;

delete_option( 'geo_seo_settings' );
delete_option( 'geo_seo_version' );

$wpdb->query( "DROP TABLE IF EXISTS {$wpdb->prefix}geo_seo_redirects" ); // phpcs:ignore

$posts = get_posts( array(
	'post_type'   => array( 'post', 'page' ),
	'numberposts' => -1,
	'fields'      => 'ids',
	'post_status' => 'any',
) );

foreach ( $posts as $post_id ) {
	delete_post_meta( $post_id, '_geo_seo_title' );
	delete_post_meta( $post_id, '_geo_seo_description' );
	delete_post_meta( $post_id, '_geo_seo_canonical' );
	delete_post_meta( $post_id, '_geo_seo_og_image' );
	delete_post_meta( $post_id, '_geo_seo_noindex' );
	delete_post_meta( $post_id, '_geo_seo_readability_notes' );
}
