<?php
namespace Geo_Seo\Modules;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Redirecciones 301 simples (origen -> destino), útiles para mantener la
 * salud del sitio (y del SEO acumulado) cuando cambian URLs.
 */
class Redirects_Module {

	public function __construct() {
		add_action( 'template_redirect', array( $this, 'maybe_redirect' ), 0 );
	}

	private static function table_name() {
		global $wpdb;
		return $wpdb->prefix . 'geo_seo_redirects';
	}

	public function maybe_redirect() {
		global $wpdb;

		$path = wp_parse_url( add_query_arg( array() ), PHP_URL_PATH );
		if ( ! $path ) {
			return;
		}
		$path = '/' . ltrim( $path, '/' );

		$table = self::table_name();
		$row   = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$table} WHERE source_path = %s", $path ) ); // phpcs:ignore

		if ( ! $row ) {
			return;
		}

		$wpdb->update( $table, array( 'hits' => $row->hits + 1 ), array( 'id' => $row->id ) );

		wp_redirect( esc_url_raw( $row->target_url ), (int) $row->status_code );
		exit;
	}

	public static function get_all() {
		global $wpdb;
		return $wpdb->get_results( 'SELECT * FROM ' . self::table_name() . ' ORDER BY id DESC' );
	}

	public static function add( $source_path, $target_url, $status_code = 301 ) {
		global $wpdb;
		$source_path = '/' . ltrim( trim( $source_path ), '/' );

		return $wpdb->insert(
			self::table_name(),
			array(
				'source_path' => $source_path,
				'target_url'  => esc_url_raw( $target_url ),
				'status_code' => (int) $status_code,
			),
			array( '%s', '%s', '%d' )
		);
	}

	public static function delete( $id ) {
		global $wpdb;
		return $wpdb->delete( self::table_name(), array( 'id' => (int) $id ), array( '%d' ) );
	}
}
