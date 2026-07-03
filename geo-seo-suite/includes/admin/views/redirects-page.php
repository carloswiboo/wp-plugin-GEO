<?php
namespace Geo_Seo\Admin;

use Geo_Seo\Modules\Redirects_Module;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$redirects = Redirects_Module::get_all();
?>
<div class="wrap">
	<h1><?php esc_html_e( 'Redirecciones 301', 'geo-seo-suite' ); ?></h1>

	<?php if ( isset( $_GET['added'] ) ) : ?>
		<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Redirección añadida.', 'geo-seo-suite' ); ?></p></div>
	<?php endif; ?>
	<?php if ( isset( $_GET['deleted'] ) ) : ?>
		<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Redirección eliminada.', 'geo-seo-suite' ); ?></p></div>
	<?php endif; ?>

	<h2><?php esc_html_e( 'Añadir nueva redirección', 'geo-seo-suite' ); ?></h2>
	<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<?php wp_nonce_field( 'geo_seo_add_redirect' ); ?>
		<input type="hidden" name="action" value="geo_seo_add_redirect" />
		<table class="form-table" role="presentation">
			<tr>
				<th><label for="source_path"><?php esc_html_e( 'Ruta de origen (ej. /pagina-vieja)', 'geo-seo-suite' ); ?></label></th>
				<td><input type="text" class="regular-text" id="source_path" name="source_path" required="required" /></td>
			</tr>
			<tr>
				<th><label for="target_url"><?php esc_html_e( 'URL de destino', 'geo-seo-suite' ); ?></label></th>
				<td><input type="url" class="regular-text" id="target_url" name="target_url" required="required" /></td>
			</tr>
			<tr>
				<th><label for="status_code"><?php esc_html_e( 'Tipo de redirección', 'geo-seo-suite' ); ?></label></th>
				<td>
					<select id="status_code" name="status_code">
						<option value="301"><?php esc_html_e( '301 - Permanente', 'geo-seo-suite' ); ?></option>
						<option value="302"><?php esc_html_e( '302 - Temporal', 'geo-seo-suite' ); ?></option>
					</select>
				</td>
			</tr>
		</table>
		<?php submit_button( __( 'Añadir redirección', 'geo-seo-suite' ) ); ?>
	</form>

	<h2><?php esc_html_e( 'Redirecciones existentes', 'geo-seo-suite' ); ?></h2>
	<table class="wp-list-table widefat fixed striped">
		<thead>
			<tr>
				<th><?php esc_html_e( 'Origen', 'geo-seo-suite' ); ?></th>
				<th><?php esc_html_e( 'Destino', 'geo-seo-suite' ); ?></th>
				<th><?php esc_html_e( 'Tipo', 'geo-seo-suite' ); ?></th>
				<th><?php esc_html_e( 'Visitas', 'geo-seo-suite' ); ?></th>
				<th></th>
			</tr>
		</thead>
		<tbody>
			<?php if ( empty( $redirects ) ) : ?>
				<tr><td colspan="5"><?php esc_html_e( 'Todavía no hay redirecciones.', 'geo-seo-suite' ); ?></td></tr>
			<?php else : ?>
				<?php foreach ( $redirects as $redirect ) : ?>
					<tr>
						<td><code><?php echo esc_html( $redirect->source_path ); ?></code></td>
						<td><code><?php echo esc_html( $redirect->target_url ); ?></code></td>
						<td><?php echo esc_html( $redirect->status_code ); ?></td>
						<td><?php echo esc_html( $redirect->hits ); ?></td>
						<td>
							<a href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=geo_seo_delete_redirect&id=' . $redirect->id ), 'geo_seo_delete_redirect' ) ); ?>"
							   onclick="return confirm('<?php echo esc_js( __( '¿Eliminar esta redirección?', 'geo-seo-suite' ) ); ?>');">
								<?php esc_html_e( 'Eliminar', 'geo-seo-suite' ); ?>
							</a>
						</td>
					</tr>
				<?php endforeach; ?>
			<?php endif; ?>
		</tbody>
	</table>
</div>
