<?php
namespace Geo_Seo\Admin;

use Geo_Seo\Settings;
use Geo_Seo\Modules\Redirects_Module;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Menú y pantallas de administración: Ajustes, Redirecciones y Acerca de.
 */
class Admin_Menu {

	/** @var array<string,object> */
	private $modules;

	public function __construct( array $modules ) {
		$this->modules = $modules;

		add_action( 'admin_menu', array( $this, 'register_menu' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'admin_post_geo_seo_add_redirect', array( $this, 'handle_add_redirect' ) );
		add_action( 'admin_post_geo_seo_delete_redirect', array( $this, 'handle_delete_redirect' ) );
	}

	public function register_menu() {
		add_menu_page(
			__( 'GEO SEO Suite', 'geo-seo-suite' ),
			__( 'GEO SEO', 'geo-seo-suite' ),
			'manage_options',
			'geo-seo-suite',
			array( $this, 'render_settings_page' ),
			'dashicons-search',
			80
		);

		add_submenu_page( 'geo-seo-suite', __( 'Ajustes', 'geo-seo-suite' ), __( 'Ajustes', 'geo-seo-suite' ), 'manage_options', 'geo-seo-suite', array( $this, 'render_settings_page' ) );
		add_submenu_page( 'geo-seo-suite', __( 'Redirecciones', 'geo-seo-suite' ), __( 'Redirecciones', 'geo-seo-suite' ), 'manage_options', 'geo-seo-suite-redirects', array( $this, 'render_redirects_page' ) );
		add_submenu_page( 'geo-seo-suite', __( 'Acerca de / Actualizaciones', 'geo-seo-suite' ), __( 'Acerca de', 'geo-seo-suite' ), 'manage_options', 'geo-seo-suite-about', array( $this, 'render_about_page' ) );
	}

	public function register_settings() {
		register_setting( 'geo_seo_settings_group', Settings::OPTION_KEY, array( $this, 'sanitize_settings' ) );
	}

	public function sanitize_settings( $input ) {
		$current = Settings::get_all();
		$clean   = $current;

		$text_fields = array(
			'organization_name', 'organization_logo', 'social_profiles',
			'default_meta_description', 'social_image', 'twitter_username',
		);
		foreach ( $text_fields as $field ) {
			if ( isset( $input[ $field ] ) ) {
				$clean[ $field ] = 'social_profiles' === $field
					? sanitize_textarea_field( $input[ $field ] )
					: sanitize_text_field( $input[ $field ] );
			}
		}

		$checkboxes = array( 'enable_schema', 'enable_breadcrumbs_schema', 'enable_sitemap', 'enable_robots_module', 'enable_llms_txt', 'enable_readability_checks' );
		foreach ( $checkboxes as $field ) {
			$clean[ $field ] = ! empty( $input[ $field ] );
		}

		$clean['llms_txt_max_items'] = isset( $input['llms_txt_max_items'] ) ? max( 1, (int) $input['llms_txt_max_items'] ) : $current['llms_txt_max_items'];

		$clean['sitemap_excluded_post_types'] = isset( $input['sitemap_excluded_post_types'] ) && is_array( $input['sitemap_excluded_post_types'] )
			? array_map( 'sanitize_key', $input['sitemap_excluded_post_types'] )
			: array();

		$ai_crawlers = array();
		foreach ( array_keys( Settings::get_known_ai_crawlers() ) as $bot ) {
			$ai_crawlers[ $bot ] = ! empty( $input['ai_crawlers'][ $bot ] );
		}
		$clean['ai_crawlers'] = $ai_crawlers;

		return $clean;
	}

	public function render_settings_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		require GEO_SEO_DIR . 'includes/admin/views/settings-page.php';
	}

	public function render_redirects_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		require GEO_SEO_DIR . 'includes/admin/views/redirects-page.php';
	}

	public function render_about_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		require GEO_SEO_DIR . 'includes/admin/views/about-page.php';
	}

	public function handle_add_redirect() {
		if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'geo_seo_add_redirect' ) ) {
			wp_die( esc_html__( 'No autorizado.', 'geo-seo-suite' ) );
		}

		$source = isset( $_POST['source_path'] ) ? sanitize_text_field( wp_unslash( $_POST['source_path'] ) ) : '';
		$target = isset( $_POST['target_url'] ) ? esc_url_raw( wp_unslash( $_POST['target_url'] ) ) : '';
		$status = isset( $_POST['status_code'] ) ? (int) $_POST['status_code'] : 301;

		if ( $source && $target ) {
			Redirects_Module::add( $source, $target, in_array( $status, array( 301, 302 ), true ) ? $status : 301 );
		}

		wp_safe_redirect( admin_url( 'admin.php?page=geo-seo-suite-redirects&added=1' ) );
		exit;
	}

	public function handle_delete_redirect() {
		if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'geo_seo_delete_redirect' ) ) {
			wp_die( esc_html__( 'No autorizado.', 'geo-seo-suite' ) );
		}

		$id = isset( $_GET['id'] ) ? (int) $_GET['id'] : 0;
		if ( $id ) {
			Redirects_Module::delete( $id );
		}

		wp_safe_redirect( admin_url( 'admin.php?page=geo-seo-suite-redirects&deleted=1' ) );
		exit;
	}
}
