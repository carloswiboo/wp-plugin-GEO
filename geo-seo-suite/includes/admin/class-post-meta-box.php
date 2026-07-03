<?php
namespace Geo_Seo\Admin;

use Geo_Seo\Modules\Readability_Module;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Metabox "SEO & GEO" en la pantalla de edición de entradas/páginas.
 */
class Post_Meta_Box {

	const NONCE_ACTION = 'geo_seo_post_meta_box';
	const NONCE_FIELD  = 'geo_seo_post_meta_box_nonce';

	private $fields = array(
		'_geo_seo_title'       => 'text',
		'_geo_seo_description' => 'textarea',
		'_geo_seo_canonical'   => 'text',
		'_geo_seo_og_image'    => 'text',
		'_geo_seo_noindex'     => 'checkbox',
	);

	public function __construct() {
		add_action( 'add_meta_boxes', array( $this, 'register' ) );
		add_action( 'save_post', array( $this, 'save' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
	}

	public function enqueue_assets( $hook ) {
		if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
			return;
		}

		$screen = get_current_screen();
		if ( ! $screen || ! in_array( $screen->post_type, array( 'post', 'page' ), true ) ) {
			return;
		}

		wp_enqueue_media();
		wp_enqueue_script( 'geo-seo-admin', GEO_SEO_URL . 'assets/js/admin.js', array( 'jquery' ), GEO_SEO_VERSION, true );
	}

	public function register() {
		foreach ( array( 'post', 'page' ) as $post_type ) {
			add_meta_box(
				'geo_seo_meta_box',
				__( 'SEO & GEO (GEO SEO Suite)', 'geo-seo-suite' ),
				array( $this, 'render' ),
				$post_type,
				'normal',
				'high'
			);
		}
	}

	public function render( $post ) {
		wp_nonce_field( self::NONCE_ACTION, self::NONCE_FIELD );

		$values = array();
		foreach ( array_keys( $this->fields ) as $key ) {
			$values[ $key ] = get_post_meta( $post->ID, $key, true );
		}
		?>
		<p>
			<label for="geo_seo_title"><strong><?php esc_html_e( 'Título SEO personalizado', 'geo-seo-suite' ); ?></strong></label><br />
			<input type="text" class="widefat" id="geo_seo_title" name="_geo_seo_title" value="<?php echo esc_attr( $values['_geo_seo_title'] ); ?>" />
		</p>
		<p>
			<label for="geo_seo_description"><strong><?php esc_html_e( 'Meta description', 'geo-seo-suite' ); ?></strong></label><br />
			<textarea class="widefat" id="geo_seo_description" name="_geo_seo_description" rows="3"><?php echo esc_textarea( $values['_geo_seo_description'] ); ?></textarea>
		</p>
		<p>
			<label for="geo_seo_canonical"><strong><?php esc_html_e( 'URL canónica (dejar vacío para usar la URL por defecto)', 'geo-seo-suite' ); ?></strong></label><br />
			<input type="text" class="widefat" id="geo_seo_canonical" name="_geo_seo_canonical" value="<?php echo esc_attr( $values['_geo_seo_canonical'] ); ?>" />
		</p>
		<p>
			<label for="geo_seo_og_image"><strong><?php esc_html_e( 'Imagen para redes sociales (Open Graph)', 'geo-seo-suite' ); ?></strong></label><br />
			<?php Admin_Menu::render_media_field( 'geo_seo_og_image', '_geo_seo_og_image', $values['_geo_seo_og_image'], __( 'Selecciona la imagen Open Graph', 'geo-seo-suite' ) ); ?>
		</p>
		<p>
			<label>
				<input type="checkbox" name="_geo_seo_noindex" value="1" <?php checked( $values['_geo_seo_noindex'], '1' ); ?> />
				<?php esc_html_e( 'No indexar esta página (noindex, nofollow)', 'geo-seo-suite' ); ?>
			</label>
		</p>
		<?php
		$notes = Readability_Module::get_notes( $post->ID );
		if ( ! empty( $notes ) ) :
			?>
			<div class="geo-seo-readability-notes" style="margin-top:12px;padding:10px;background:#fcf9e8;border-left:4px solid #dba617;">
				<strong><?php esc_html_e( 'Notas de legibilidad / GEO:', 'geo-seo-suite' ); ?></strong>
				<ul style="margin:6px 0 0 18px;list-style:disc;">
					<?php foreach ( $notes as $note ) : ?>
						<li><?php echo esc_html( $note ); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
			<?php
		endif;
	}

	public function save( $post_id ) {
		if ( ! isset( $_POST[ self::NONCE_FIELD ] ) || ! wp_verify_nonce( $_POST[ self::NONCE_FIELD ], self::NONCE_ACTION ) ) {
			return;
		}
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		foreach ( $this->fields as $key => $type ) {
			if ( 'checkbox' === $type ) {
				update_post_meta( $post_id, $key, isset( $_POST[ $key ] ) ? '1' : '' );
				continue;
			}
			if ( ! isset( $_POST[ $key ] ) ) {
				continue;
			}
			$value = 'textarea' === $type
				? sanitize_textarea_field( wp_unslash( $_POST[ $key ] ) )
				: sanitize_text_field( wp_unslash( $_POST[ $key ] ) );
			update_post_meta( $post_id, $key, $value );
		}
	}
}
