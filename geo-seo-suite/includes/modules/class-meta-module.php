<?php
namespace Geo_Seo\Modules;

use Geo_Seo\Settings;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Título, meta description, canonical, Open Graph, Twitter Cards y robots
 * (noindex/nofollow) por entrada.
 */
class Meta_Module {

	public function __construct() {
		if ( Compat_Module::has_conflicting_seo_plugin() ) {
			return;
		}

		add_filter( 'pre_get_document_title', array( $this, 'filter_title' ) );
		add_action( 'wp_head', array( $this, 'output_meta_tags' ), 1 );
	}

	public function filter_title( $title ) {
		if ( ! is_singular() ) {
			return $title;
		}
		$custom = get_post_meta( get_queried_object_id(), '_geo_seo_title', true );
		return $custom ? $custom : $title;
	}

	public function output_meta_tags() {
		if ( is_singular() ) {
			$this->output_singular_tags();
		} else {
			$this->output_generic_tags();
		}
	}

	private function output_singular_tags() {
		$post_id     = get_queried_object_id();
		$description = get_post_meta( $post_id, '_geo_seo_description', true );
		if ( ! $description ) {
			$description = Settings::get( 'default_meta_description' );
		}
		if ( ! $description ) {
			$description = wp_trim_words( wp_strip_all_tags( get_the_excerpt( $post_id ) ), 30, '…' );
		}

		$canonical = get_post_meta( $post_id, '_geo_seo_canonical', true );
		if ( ! $canonical ) {
			$canonical = get_permalink( $post_id );
		}

		$noindex = get_post_meta( $post_id, '_geo_seo_noindex', true );
		$og_image = get_post_meta( $post_id, '_geo_seo_og_image', true );
		if ( ! $og_image && has_post_thumbnail( $post_id ) ) {
			$og_image = get_the_post_thumbnail_url( $post_id, 'large' );
		}
		if ( ! $og_image ) {
			$og_image = Settings::get( 'social_image' );
		}

		$title = get_post_meta( $post_id, '_geo_seo_title', true );
		if ( ! $title ) {
			$title = get_the_title( $post_id );
		}

		$this->print_tags( $title, $description, $canonical, $noindex, $og_image, 'article' );
	}

	private function output_generic_tags() {
		$description = Settings::get( 'default_meta_description' );
		if ( ! $description ) {
			$description = get_bloginfo( 'description' );
		}
		$canonical = self::get_current_url();
		$og_image  = Settings::get( 'social_image' );
		$title     = wp_get_document_title();

		$this->print_tags( $title, $description, $canonical, false, $og_image, 'website' );
	}

	private function print_tags( $title, $description, $canonical, $noindex, $og_image, $og_type ) {
		if ( $description ) {
			printf( '<meta name="description" content="%s" />' . "\n", esc_attr( $description ) );
		}
		if ( $canonical ) {
			printf( '<link rel="canonical" href="%s" />' . "\n", esc_url( $canonical ) );
		}
		if ( $noindex ) {
			echo '<meta name="robots" content="noindex,nofollow" />' . "\n";
		}

		printf( '<meta property="og:type" content="%s" />' . "\n", esc_attr( $og_type ) );
		printf( '<meta property="og:title" content="%s" />' . "\n", esc_attr( $title ) );
		if ( $description ) {
			printf( '<meta property="og:description" content="%s" />' . "\n", esc_attr( $description ) );
		}
		if ( $canonical ) {
			printf( '<meta property="og:url" content="%s" />' . "\n", esc_url( $canonical ) );
		}
		printf( '<meta property="og:site_name" content="%s" />' . "\n", esc_attr( get_bloginfo( 'name' ) ) );
		if ( $og_image ) {
			printf( '<meta property="og:image" content="%s" />' . "\n", esc_url( $og_image ) );
		}

		echo '<meta name="twitter:card" content="' . ( $og_image ? 'summary_large_image' : 'summary' ) . '" />' . "\n";
		$twitter_username = Settings::get( 'twitter_username' );
		if ( $twitter_username ) {
			printf( '<meta name="twitter:site" content="@%s" />' . "\n", esc_attr( ltrim( $twitter_username, '@' ) ) );
		}
	}

	public static function get_current_url() {
		global $wp;
		return home_url( add_query_arg( array(), $wp->request ) );
	}
}
