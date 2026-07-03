<?php
namespace Geo_Seo\Modules;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Detecta otros plugins de SEO activos para evitar salida duplicada de
 * metaetiquetas / datos estructurados.
 */
class Compat_Module {

	public function __construct() {
		add_action( 'admin_notices', array( $this, 'maybe_notice' ) );
	}

	public static function has_conflicting_seo_plugin() {
		return defined( 'WPSEO_VERSION' )
			|| class_exists( 'RankMath' )
			|| defined( 'AIOSEO_VERSION' )
			|| class_exists( 'All_in_One_SEO_Pack' );
	}

	public function maybe_notice() {
		if ( ! self::has_conflicting_seo_plugin() || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		echo '<div class="notice notice-warning"><p>' .
			esc_html__( 'GEO SEO Suite detectó otro plugin de SEO activo (Yoast SEO / Rank Math / AIOSEO). Para evitar metaetiquetas y datos estructurados duplicados, revisa los ajustes de ambos plugins en Ajustes → GEO SEO.', 'geo-seo-suite' ) .
			'</p></div>';
	}
}
