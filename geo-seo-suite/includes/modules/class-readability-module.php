<?php
namespace Geo_Seo\Modules;

use Geo_Seo\Settings;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Analiza el contenido al guardar una entrada y deja notas de legibilidad /
 * HTML semántico (jerarquía de encabezados, alt de imágenes). Solo señala
 * problemas — no reescribe contenido automáticamente.
 */
class Readability_Module {

	const META_KEY = '_geo_seo_readability_notes';

	public function __construct() {
		if ( ! Settings::get( 'enable_readability_checks', true ) ) {
			return;
		}
		add_action( 'save_post', array( $this, 'analyze_on_save' ), 20, 2 );
	}

	public function analyze_on_save( $post_id, $post ) {
		if ( wp_is_post_autosave( $post_id ) || wp_is_post_revision( $post_id ) ) {
			return;
		}
		if ( ! in_array( $post->post_type, array( 'post', 'page' ), true ) ) {
			return;
		}

		$notes = self::analyze_content( $post->post_content );
		update_post_meta( $post_id, self::META_KEY, $notes );
	}

	/**
	 * @return string[] lista de avisos legibles para el editor.
	 */
	public static function analyze_content( $content ) {
		$notes = array();

		$h1_count = preg_match_all( '/<h1[\s>]/i', $content );
		if ( $h1_count > 1 ) {
			$notes[] = sprintf(
				__( 'Se encontraron %d encabezados H1. Usa solo uno por página para una jerarquía clara.', 'geo-seo-suite' ),
				$h1_count
			);
		}

		if ( preg_match_all( '/<img\b[^>]*>/i', $content, $images ) ) {
			$missing_alt = 0;
			foreach ( $images[0] as $img_tag ) {
				if ( ! preg_match( '/alt\s*=\s*["\'][^"\']+["\']/i', $img_tag ) ) {
					$missing_alt++;
				}
			}
			if ( $missing_alt > 0 ) {
				$notes[] = sprintf(
					__( '%d imagen(es) sin texto alternativo (atributo alt). Añádelo para accesibilidad y comprensión por IA.', 'geo-seo-suite' ),
					$missing_alt
				);
			}
		}

		$text = wp_strip_all_tags( $content );
		$word_count = str_word_count( $text );
		if ( $word_count > 0 && $word_count < 150 ) {
			$notes[] = __( 'El contenido es muy breve (menos de 150 palabras). Un contenido más extenso suele dar mejores señales a buscadores e IA.', 'geo-seo-suite' );
		}

		if ( ! preg_match( '/<h[2-6][\s>]/i', $content ) && $word_count > 300 ) {
			$notes[] = __( 'No se detectaron subtítulos (H2-H6) en un contenido largo. Los subtítulos ayudan a la IA a extraer respuestas puntuales.', 'geo-seo-suite' );
		}

		return $notes;
	}

	public static function get_notes( $post_id ) {
		return get_post_meta( $post_id, self::META_KEY, true ) ?: array();
	}
}
