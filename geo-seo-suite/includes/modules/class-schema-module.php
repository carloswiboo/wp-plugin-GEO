<?php
namespace Geo_Seo\Modules;

use Geo_Seo\Settings;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Datos estructurados JSON-LD (Schema.org): Organization, WebSite, Article,
 * BreadcrumbList, FAQPage (shortcode) y Product (si hay WooCommerce).
 * Esta es la señal más directa para que los motores de IA generativa
 * entiendan y citen el contenido del sitio.
 */
class Schema_Module {

	/** @var array<int,array> preguntas/respuestas recolectadas por el shortcode [geo_faq] en el request actual */
	private $collected_faqs = array();

	public function __construct() {
		if ( ! Settings::get( 'enable_schema', true ) || Compat_Module::has_conflicting_seo_plugin() ) {
			return;
		}

		add_action( 'wp_footer', array( $this, 'output_json_ld' ) );
		add_shortcode( 'geo_faq', array( $this, 'shortcode_faq' ) );
	}

	public function output_json_ld() {
		$graph = array();

		$graph[] = $this->build_organization();
		$graph[] = $this->build_website();

		if ( is_singular() ) {
			$post_id = get_queried_object_id();

			if ( 'product' === get_post_type( $post_id ) && function_exists( 'wc_get_product' ) ) {
				$product_node = $this->build_product( $post_id );
				if ( $product_node ) {
					$graph[] = $product_node;
				}
			} else {
				$graph[] = $this->build_article( $post_id );
			}

			if ( Settings::get( 'enable_breadcrumbs_schema', true ) ) {
				$breadcrumb = $this->build_breadcrumbs( $post_id );
				if ( $breadcrumb ) {
					$graph[] = $breadcrumb;
				}
			}
		}

		// Los [geo_faq] se ejecutan durante the_content(), antes de wp_footer,
		// así que ya tenemos las preguntas recolectadas en este punto.
		if ( ! empty( $this->collected_faqs ) ) {
			$graph[] = array(
				'@type'      => 'FAQPage',
				'mainEntity' => array_map(
					function ( $faq ) {
						return array(
							'@type'          => 'Question',
							'name'           => $faq['question'],
							'acceptedAnswer' => array(
								'@type' => 'Answer',
								'text'  => $faq['answer'],
							),
						);
					},
					$this->collected_faqs
				),
			);
		}

		$graph = array_values( array_filter( $graph ) );
		if ( empty( $graph ) ) {
			return;
		}

		$data = array(
			'@context' => 'https://schema.org',
			'@graph'   => $graph,
		);

		echo "\n" . '<script type="application/ld+json">' .
			wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) .
			'</script>' . "\n";
	}

	private function build_organization() {
		$name = Settings::get( 'organization_name' ) ?: get_bloginfo( 'name' );
		$logo = Settings::get( 'organization_logo' );

		$node = array(
			'@type' => 'Organization',
			'@id'   => home_url( '/#organization' ),
			'name'  => $name,
			'url'   => home_url( '/' ),
		);

		if ( $logo ) {
			$node['logo'] = $logo;
		}

		$profiles = array_filter( array_map( 'trim', explode( "\n", (string) Settings::get( 'social_profiles' ) ) ) );
		if ( ! empty( $profiles ) ) {
			$node['sameAs'] = array_values( $profiles );
		}

		return $node;
	}

	private function build_website() {
		return array(
			'@type'           => 'WebSite',
			'@id'             => home_url( '/#website' ),
			'url'             => home_url( '/' ),
			'name'            => get_bloginfo( 'name' ),
			'publisher'       => array( '@id' => home_url( '/#organization' ) ),
			'potentialAction' => array(
				'@type'       => 'SearchAction',
				'target'      => home_url( '/?s={search_term_string}' ),
				'query-input' => 'required name=search_term_string',
			),
		);
	}

	private function build_article( $post_id ) {
		if ( 'post' !== get_post_type( $post_id ) && 'page' !== get_post_type( $post_id ) ) {
			return null;
		}

		$author_id = get_post_field( 'post_author', $post_id );

		$node = array(
			'@type'         => 'post' === get_post_type( $post_id ) ? 'BlogPosting' : 'WebPage',
			'@id'           => get_permalink( $post_id ) . '#article',
			'headline'      => get_the_title( $post_id ),
			'url'           => get_permalink( $post_id ),
			'datePublished' => get_the_date( 'c', $post_id ),
			'dateModified'  => get_the_modified_date( 'c', $post_id ),
			'author'        => array(
				'@type' => 'Person',
				'name'  => get_the_author_meta( 'display_name', $author_id ),
			),
			'publisher'     => array( '@id' => home_url( '/#organization' ) ),
			'mainEntityOfPage' => array(
				'@type' => 'WebPage',
				'@id'   => get_permalink( $post_id ),
			),
		);

		if ( has_post_thumbnail( $post_id ) ) {
			$node['image'] = get_the_post_thumbnail_url( $post_id, 'large' );
		}

		return $node;
	}

	private function build_breadcrumbs( $post_id ) {
		$items = array( array( 'name' => get_bloginfo( 'name' ), 'url' => home_url( '/' ) ) );

		if ( 'page' === get_post_type( $post_id ) ) {
			$ancestors = array_reverse( get_post_ancestors( $post_id ) );
			foreach ( $ancestors as $ancestor_id ) {
				$items[] = array( 'name' => get_the_title( $ancestor_id ), 'url' => get_permalink( $ancestor_id ) );
			}
		} elseif ( 'post' === get_post_type( $post_id ) ) {
			$categories = get_the_category( $post_id );
			if ( ! empty( $categories ) ) {
				$items[] = array( 'name' => $categories[0]->name, 'url' => get_category_link( $categories[0] ) );
			}
		}

		$items[] = array( 'name' => get_the_title( $post_id ), 'url' => get_permalink( $post_id ) );

		$list_items = array();
		foreach ( $items as $position => $item ) {
			$list_items[] = array(
				'@type'    => 'ListItem',
				'position' => $position + 1,
				'name'     => $item['name'],
				'item'     => $item['url'],
			);
		}

		return array(
			'@type'           => 'BreadcrumbList',
			'itemListElement' => $list_items,
		);
	}

	private function build_product( $post_id ) {
		$product = wc_get_product( $post_id );
		if ( ! $product ) {
			return null;
		}

		return array(
			'@type'       => 'Product',
			'@id'         => get_permalink( $post_id ) . '#product',
			'name'        => $product->get_name(),
			'description' => wp_strip_all_tags( $product->get_short_description() ?: $product->get_description() ),
			'sku'         => $product->get_sku(),
			'image'       => wp_get_attachment_url( $product->get_image_id() ),
			'offers'      => array(
				'@type'         => 'Offer',
				'url'           => get_permalink( $post_id ),
				'priceCurrency' => get_woocommerce_currency(),
				'price'         => $product->get_price(),
				'availability'  => $product->is_in_stock() ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
			),
		);
	}

	/**
	 * Shortcode: [geo_faq question="¿Pregunta?"]Respuesta en texto plano.[/geo_faq]
	 * Se puede repetir varias veces en una misma entrada; todas se agrupan
	 * en un único bloque FAQPage al final de la página.
	 */
	public function shortcode_faq( $atts, $content = '' ) {
		$atts = shortcode_atts( array( 'question' => '' ), $atts, 'geo_faq' );

		$question = trim( $atts['question'] );
		$answer   = trim( wp_strip_all_tags( do_shortcode( $content ) ) );

		if ( $question && $answer ) {
			$this->collected_faqs[] = array(
				'question' => $question,
				'answer'   => $answer,
			);
		}

		return sprintf(
			'<div class="geo-faq-item"><h3 class="geo-faq-question">%s</h3><div class="geo-faq-answer">%s</div></div>',
			esc_html( $question ),
			wp_kses_post( $content )
		);
	}
}
