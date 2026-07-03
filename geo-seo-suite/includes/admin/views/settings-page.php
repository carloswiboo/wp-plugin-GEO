<?php
namespace Geo_Seo\Admin;

use Geo_Seo\Settings;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$settings     = Settings::get_all();
$ai_crawlers  = Settings::get_known_ai_crawlers();
$post_types   = get_post_types( array( 'public' => true ), 'objects' );
?>
<div class="wrap">
	<h1><?php esc_html_e( 'GEO SEO Suite — Ajustes', 'geo-seo-suite' ); ?></h1>
	<p><?php esc_html_e( 'Configura cómo tu sitio se presenta a buscadores tradicionales y a motores de IA generativa.', 'geo-seo-suite' ); ?></p>

	<form method="post" action="options.php">
		<?php settings_fields( 'geo_seo_settings_group' ); ?>

		<h2 class="title"><?php esc_html_e( 'General', 'geo-seo-suite' ); ?></h2>
		<table class="form-table" role="presentation">
			<tr>
				<th><label for="organization_name"><?php esc_html_e( 'Nombre de la organización', 'geo-seo-suite' ); ?></label></th>
				<td><input type="text" class="regular-text" id="organization_name" name="geo_seo_settings[organization_name]" value="<?php echo esc_attr( $settings['organization_name'] ); ?>" /></td>
			</tr>
			<tr>
				<th><label for="organization_logo"><?php esc_html_e( 'URL del logo', 'geo-seo-suite' ); ?></label></th>
				<td><?php Admin_Menu::render_media_field( 'organization_logo', 'geo_seo_settings[organization_logo]', $settings['organization_logo'], __( 'Selecciona el logo', 'geo-seo-suite' ) ); ?></td>
			</tr>
			<tr>
				<th><label for="social_profiles"><?php esc_html_e( 'Perfiles sociales (uno por línea)', 'geo-seo-suite' ); ?></label></th>
				<td><textarea class="large-text" rows="4" id="social_profiles" name="geo_seo_settings[social_profiles]"><?php echo esc_textarea( $settings['social_profiles'] ); ?></textarea>
				<p class="description"><?php esc_html_e( 'Se usan como sameAs en los datos estructurados de Organization.', 'geo-seo-suite' ); ?></p></td>
			</tr>
			<tr>
				<th><label for="default_meta_description"><?php esc_html_e( 'Meta description por defecto', 'geo-seo-suite' ); ?></label></th>
				<td><textarea class="large-text" rows="2" id="default_meta_description" name="geo_seo_settings[default_meta_description]"><?php echo esc_textarea( $settings['default_meta_description'] ); ?></textarea></td>
			</tr>
		</table>

		<h2 class="title"><?php esc_html_e( 'Social (Open Graph / Twitter)', 'geo-seo-suite' ); ?></h2>
		<table class="form-table" role="presentation">
			<tr>
				<th><label for="social_image"><?php esc_html_e( 'Imagen social por defecto', 'geo-seo-suite' ); ?></label></th>
				<td><?php Admin_Menu::render_media_field( 'social_image', 'geo_seo_settings[social_image]', $settings['social_image'], __( 'Selecciona la imagen social', 'geo-seo-suite' ) ); ?></td>
			</tr>
			<tr>
				<th><label for="twitter_username"><?php esc_html_e( 'Usuario de Twitter/X', 'geo-seo-suite' ); ?></label></th>
				<td>@<input type="text" id="twitter_username" name="geo_seo_settings[twitter_username]" value="<?php echo esc_attr( $settings['twitter_username'] ); ?>" /></td>
			</tr>
		</table>

		<h2 class="title"><?php esc_html_e( 'Datos estructurados (Schema.org)', 'geo-seo-suite' ); ?></h2>
		<table class="form-table" role="presentation">
			<tr>
				<th><?php esc_html_e( 'Activar Schema.org', 'geo-seo-suite' ); ?></th>
				<td><label><input type="checkbox" name="geo_seo_settings[enable_schema]" value="1" <?php checked( $settings['enable_schema'] ); ?> /> <?php esc_html_e( 'Organization, WebSite, Article, FAQPage, Product', 'geo-seo-suite' ); ?></label></td>
			</tr>
			<tr>
				<th><?php esc_html_e( 'Breadcrumbs en Schema', 'geo-seo-suite' ); ?></th>
				<td><label><input type="checkbox" name="geo_seo_settings[enable_breadcrumbs_schema]" value="1" <?php checked( $settings['enable_breadcrumbs_schema'] ); ?> /> <?php esc_html_e( 'Incluir BreadcrumbList', 'geo-seo-suite' ); ?></label></td>
			</tr>
		</table>

		<h2 class="title"><?php esc_html_e( 'Sitemap XML', 'geo-seo-suite' ); ?></h2>
		<table class="form-table" role="presentation">
			<tr>
				<th><?php esc_html_e( 'Activar sitemap', 'geo-seo-suite' ); ?></th>
				<td><label><input type="checkbox" name="geo_seo_settings[enable_sitemap]" value="1" <?php checked( $settings['enable_sitemap'] ); ?> /> <?php echo esc_html( home_url( '/wp-sitemap.xml' ) ); ?></label></td>
			</tr>
			<tr>
				<th><?php esc_html_e( 'Excluir tipos de contenido', 'geo-seo-suite' ); ?></th>
				<td>
					<?php foreach ( $post_types as $post_type ) : ?>
						<label style="display:block;">
							<input type="checkbox" name="geo_seo_settings[sitemap_excluded_post_types][]" value="<?php echo esc_attr( $post_type->name ); ?>" <?php checked( in_array( $post_type->name, $settings['sitemap_excluded_post_types'], true ) ); ?> />
							<?php echo esc_html( $post_type->label ); ?>
						</label>
					<?php endforeach; ?>
				</td>
			</tr>
		</table>

		<h2 class="title"><?php esc_html_e( 'robots.txt y bots de IA (GEO)', 'geo-seo-suite' ); ?></h2>
		<table class="form-table" role="presentation">
			<tr>
				<th><?php esc_html_e( 'Activar control de robots.txt', 'geo-seo-suite' ); ?></th>
				<td><label><input type="checkbox" name="geo_seo_settings[enable_robots_module]" value="1" <?php checked( $settings['enable_robots_module'] ); ?> /> <?php esc_html_e( 'Permite gestionar qué bots de IA pueden rastrear el sitio', 'geo-seo-suite' ); ?></label></td>
			</tr>
			<tr>
				<th><?php esc_html_e( 'Bots de IA permitidos', 'geo-seo-suite' ); ?></th>
				<td>
					<?php foreach ( $ai_crawlers as $bot => $label ) : ?>
						<label style="display:block;">
							<input type="checkbox" name="geo_seo_settings[ai_crawlers][<?php echo esc_attr( $bot ); ?>]" value="1" <?php checked( ! empty( $settings['ai_crawlers'][ $bot ] ) ); ?> />
							<code><?php echo esc_html( $bot ); ?></code> — <?php echo esc_html( $label ); ?>
						</label>
					<?php endforeach; ?>
					<p class="description"><?php esc_html_e( 'Desmarca un bot para bloquearlo explícitamente en robots.txt (Disallow: /). Por defecto todos están permitidos para maximizar la visibilidad del sitio en respuestas de IA.', 'geo-seo-suite' ); ?></p>
				</td>
			</tr>
		</table>

		<h2 class="title"><?php esc_html_e( 'llms.txt', 'geo-seo-suite' ); ?></h2>
		<table class="form-table" role="presentation">
			<tr>
				<th><?php esc_html_e( 'Activar llms.txt / llms-full.txt', 'geo-seo-suite' ); ?></th>
				<td><label><input type="checkbox" name="geo_seo_settings[enable_llms_txt]" value="1" <?php checked( $settings['enable_llms_txt'] ); ?> /> <?php echo esc_html( home_url( '/llms.txt' ) ); ?></label></td>
			</tr>
			<tr>
				<th><label for="llms_txt_max_items"><?php esc_html_e( 'Máximo de páginas/entradas a listar', 'geo-seo-suite' ); ?></label></th>
				<td><input type="number" min="1" id="llms_txt_max_items" name="geo_seo_settings[llms_txt_max_items]" value="<?php echo esc_attr( $settings['llms_txt_max_items'] ); ?>" /></td>
			</tr>
		</table>

		<h2 class="title"><?php esc_html_e( 'Legibilidad', 'geo-seo-suite' ); ?></h2>
		<table class="form-table" role="presentation">
			<tr>
				<th><?php esc_html_e( 'Activar avisos de legibilidad', 'geo-seo-suite' ); ?></th>
				<td><label><input type="checkbox" name="geo_seo_settings[enable_readability_checks]" value="1" <?php checked( $settings['enable_readability_checks'] ); ?> /> <?php esc_html_e( 'Muestra notas en el editor sobre encabezados, alt de imágenes, etc.', 'geo-seo-suite' ); ?></label></td>
			</tr>
		</table>

		<?php submit_button(); ?>
	</form>

	<p>
		<?php
		printf(
			/* translators: %s: shortcode de ejemplo */
			esc_html__( 'Tip: usa el shortcode %s en cualquier entrada o página para generar automáticamente un bloque FAQ visible y su Schema.org FAQPage correspondiente.', 'geo-seo-suite' ),
			'<code>[geo_faq question="¿Pregunta?"]Respuesta aquí.[/geo_faq]</code>'
		);
		?>
	</p>
</div>
