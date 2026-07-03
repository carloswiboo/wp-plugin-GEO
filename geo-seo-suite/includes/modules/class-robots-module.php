<?php
namespace Geo_Seo\Modules;

use Geo_Seo\Settings;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Controla robots.txt, con foco en permitir/bloquear explícitamente a los
 * bots de rastreo de motores de IA (GPTBot, ClaudeBot, PerplexityBot, etc.).
 * Esto es el núcleo del componente "GEO": decide si el sitio es visible
 * para los motores de IA generativa.
 */
class Robots_Module {

	public function __construct() {
		add_filter( 'robots_txt', array( $this, 'filter_robots_txt' ), 10, 2 );
		add_action( 'admin_notices', array( $this, 'maybe_physical_file_notice' ) );
	}

	public function filter_robots_txt( $output, $public ) {
		if ( ! Settings::get( 'enable_robots_module', true ) ) {
			return $output;
		}

		$ai_crawlers = (array) Settings::get( 'ai_crawlers', array() );
		$blocked     = array();

		foreach ( $ai_crawlers as $bot => $allowed ) {
			if ( ! $allowed ) {
				$blocked[] = $bot;
			}
		}

		if ( empty( $blocked ) ) {
			return $output;
		}

		$output .= "\n# Bots de IA bloqueados desde GEO SEO Suite\n";
		foreach ( $blocked as $bot ) {
			$output .= "User-agent: {$bot}\n";
			$output .= "Disallow: /\n\n";
		}

		return $output;
	}

	/**
	 * WordPress solo usa el filtro robots_txt si no existe un robots.txt
	 * físico en la raíz del sitio. Avisamos al admin si detectamos uno,
	 * porque en ese caso los toggles de bots de IA no tendrán efecto.
	 */
	public function maybe_physical_file_notice() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$physical_file = ABSPATH . 'robots.txt';
		if ( ! file_exists( $physical_file ) ) {
			return;
		}

		echo '<div class="notice notice-warning"><p>' .
			esc_html__( 'GEO SEO Suite detectó un archivo robots.txt físico en la raíz del sitio. WordPress lo usará en lugar del robots.txt dinámico, así que los controles de bots de IA de este plugin no tendrán efecto hasta que elimines o edites ese archivo manualmente.', 'geo-seo-suite' ) .
			'</p></div>';
	}
}
