<?php
namespace Geo_Seo\Modules;

use Geo_Seo\Settings;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Aprovecha el sitemap XML nativo de WordPress (WP_Sitemaps, desde WP 5.5)
 * en lugar de generar uno propio, para no chocar con otros plugins de SEO.
 * Solo añade control de exclusión de tipos de contenido.
 */
class Sitemap_Module {

	public function __construct() {
		add_filter( 'wp_sitemaps_enabled', array( $this, 'filter_enabled' ) );
		add_filter( 'wp_sitemaps_post_types', array( $this, 'filter_excluded_post_types' ) );
	}

	public function filter_enabled( $enabled ) {
		return Settings::get( 'enable_sitemap', true ) ? $enabled : false;
	}

	public function filter_excluded_post_types( $post_types ) {
		$excluded = (array) Settings::get( 'sitemap_excluded_post_types', array() );
		foreach ( $excluded as $post_type ) {
			unset( $post_types[ $post_type ] );
		}
		return $post_types;
	}

	public static function get_sitemap_url() {
		return home_url( '/wp-sitemap.xml' );
	}
}
