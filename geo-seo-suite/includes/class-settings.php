<?php
namespace Geo_Seo;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Acceso centralizado a las opciones del plugin (una sola fila en wp_options).
 */
class Settings {

	const OPTION_KEY = 'geo_seo_settings';

	/**
	 * Bots de IA conocidos que pueden citar/leer el sitio. Permitidos por defecto
	 * para maximizar la visibilidad del sitio en respuestas de IA (GEO).
	 */
	public static function get_known_ai_crawlers() {
		return array(
			'GPTBot'           => 'OpenAI · entrenamiento e indexación (ChatGPT)',
			'OAI-SearchBot'    => 'OpenAI · búsqueda en ChatGPT',
			'ChatGPT-User'     => 'OpenAI · navegación en vivo desde ChatGPT',
			'ClaudeBot'        => 'Anthropic · Claude',
			'anthropic-ai'     => 'Anthropic · entrenamiento',
			'Claude-Web'       => 'Anthropic · navegación en vivo',
			'PerplexityBot'    => 'Perplexity · indexación',
			'Perplexity-User'  => 'Perplexity · navegación en vivo',
			'Google-Extended'  => 'Google · Gemini / AI Overviews',
			'CCBot'            => 'Common Crawl (usado para entrenar muchos LLMs)',
			'Bytespider'       => 'ByteDance / TikTok',
			'Amazonbot'        => 'Amazon (Alexa/IA)',
			'Applebot-Extended'=> 'Apple Intelligence',
			'meta-externalagent' => 'Meta IA',
		);
	}

	public static function get_defaults() {
		$ai_crawlers_default = array();
		foreach ( array_keys( self::get_known_ai_crawlers() ) as $bot ) {
			$ai_crawlers_default[ $bot ] = true; // permitido por defecto
		}

		return array(
			'organization_name' => get_bloginfo( 'name' ),
			'organization_logo' => '',
			'social_profiles'   => '',
			'default_meta_description' => '',
			'social_image'      => '',
			'twitter_username'  => '',
			'enable_schema'     => true,
			'enable_breadcrumbs_schema' => true,
			'enable_sitemap'    => true,
			'sitemap_excluded_post_types' => array(),
			'enable_robots_module' => true,
			'ai_crawlers'       => $ai_crawlers_default,
			'enable_llms_txt'   => true,
			'llms_txt_max_items' => 50,
			'enable_readability_checks' => true,
		);
	}

	public static function get_all() {
		$settings = get_option( self::OPTION_KEY, array() );
		return wp_parse_args( $settings, self::get_defaults() );
	}

	public static function get( $key, $default = null ) {
		$settings = self::get_all();
		return isset( $settings[ $key ] ) ? $settings[ $key ] : $default;
	}

	public static function update( array $new_values ) {
		$settings = array_merge( self::get_all(), $new_values );
		update_option( self::OPTION_KEY, $settings );
		return $settings;
	}
}
