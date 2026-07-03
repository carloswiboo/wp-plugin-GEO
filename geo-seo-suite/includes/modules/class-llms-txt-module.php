<?php
namespace Geo_Seo\Modules;

use Geo_Seo\Settings;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Genera /llms.txt y /llms-full.txt siguiendo el estándar emergente
 * llmstxt.org: un índice en Markdown pensado para que los modelos de
 * lenguaje entiendan rápidamente de qué trata el sitio y dónde está
 * el contenido relevante.
 */
class Llms_Txt_Module {

	const TRANSIENT_KEY      = 'geo_seo_llms_txt';
	const TRANSIENT_KEY_FULL = 'geo_seo_llms_txt_full';

	public function __construct() {
		add_action( 'init', array( $this, 'add_rewrite_rules' ) );
		add_filter( 'query_vars', array( $this, 'add_query_vars' ) );
		add_action( 'template_redirect', array( $this, 'maybe_serve_llms_txt' ) );

		add_action( 'save_post', array( $this, 'invalidate_cache' ) );
		add_action( 'deleted_post', array( $this, 'invalidate_cache' ) );
	}

	public function add_rewrite_rules() {
		add_rewrite_rule( '^llms\.txt$', 'index.php?geo_seo_llms_txt=1', 'top' );
		add_rewrite_rule( '^llms-full\.txt$', 'index.php?geo_seo_llms_txt=full', 'top' );
	}

	public function add_query_vars( $vars ) {
		$vars[] = 'geo_seo_llms_txt';
		return $vars;
	}

	public function invalidate_cache() {
		delete_transient( self::TRANSIENT_KEY );
		delete_transient( self::TRANSIENT_KEY_FULL );
	}

	public function maybe_serve_llms_txt() {
		$mode = get_query_var( 'geo_seo_llms_txt' );
		if ( ! $mode || ! Settings::get( 'enable_llms_txt', true ) ) {
			return;
		}

		$is_full = ( 'full' === $mode );
		$cache_key = $is_full ? self::TRANSIENT_KEY_FULL : self::TRANSIENT_KEY;

		$content = get_transient( $cache_key );
		if ( false === $content ) {
			$content = $is_full ? $this->build_full_content() : $this->build_index_content();
			set_transient( $cache_key, $content, DAY_IN_SECONDS );
		}

		nocache_headers();
		header( 'Content-Type: text/plain; charset=utf-8' );
		echo $content; // phpcs:ignore -- ya es texto plano generado internamente.
		exit;
	}

	private function build_index_content() {
		$lines = array();

		$lines[] = '# ' . get_bloginfo( 'name' );
		$lines[] = '';
		$tagline = get_bloginfo( 'description' );
		if ( $tagline ) {
			$lines[] = '> ' . $tagline;
			$lines[] = '';
		}

		$front_desc = Settings::get( 'default_meta_description' );
		if ( $front_desc ) {
			$lines[] = $front_desc;
			$lines[] = '';
		}

		$max_items = (int) Settings::get( 'llms_txt_max_items', 50 );

		$pages = get_pages( array( 'sort_column' => 'menu_order', 'number' => $max_items ) );
		if ( ! empty( $pages ) ) {
			$lines[] = '## Páginas';
			foreach ( $pages as $page ) {
				$lines[] = $this->markdown_link_line( $page );
			}
			$lines[] = '';
		}

		$posts = get_posts( array(
			'post_type'      => 'post',
			'posts_per_page' => $max_items,
			'orderby'        => 'date',
			'order'          => 'DESC',
		) );
		if ( ! empty( $posts ) ) {
			$lines[] = '## Entradas recientes';
			foreach ( $posts as $post ) {
				$lines[] = $this->markdown_link_line( $post );
			}
			$lines[] = '';
		}

		$lines[] = '## Recursos adicionales';
		$lines[] = '- [Sitemap XML](' . home_url( '/wp-sitemap.xml' ) . ')';
		$lines[] = '- [Contenido completo (llms-full.txt)](' . home_url( '/llms-full.txt' ) . ')';

		return implode( "\n", $lines ) . "\n";
	}

	private function build_full_content() {
		$max_items = (int) Settings::get( 'llms_txt_max_items', 50 );
		$lines     = array( '# ' . get_bloginfo( 'name' ), '' );

		$items = get_posts( array(
			'post_type'      => array( 'post', 'page' ),
			'posts_per_page' => $max_items,
			'orderby'        => 'date',
			'order'          => 'DESC',
		) );

		foreach ( $items as $item ) {
			$lines[] = '## ' . $item->post_title;
			$lines[] = '';
			$lines[] = 'URL: ' . get_permalink( $item );
			$lines[] = '';
			$lines[] = wp_strip_all_tags( $item->post_content );
			$lines[] = '';
			$lines[] = '---';
			$lines[] = '';
		}

		return implode( "\n", $lines ) . "\n";
	}

	private function markdown_link_line( $post ) {
		$excerpt = wp_trim_words( wp_strip_all_tags( $post->post_content ), 20, '…' );
		$line    = '- [' . $post->post_title . '](' . get_permalink( $post ) . ')';
		if ( $excerpt ) {
			$line .= ': ' . $excerpt;
		}
		return $line;
	}

	public static function get_llms_txt_url() {
		return home_url( '/llms.txt' );
	}
}
