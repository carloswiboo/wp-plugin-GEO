<?php
namespace Geo_Seo\Admin;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="wrap">
	<h1><?php esc_html_e( 'Acerca de GEO SEO Suite', 'geo-seo-suite' ); ?></h1>

	<table class="form-table" role="presentation">
		<tr>
			<th><?php esc_html_e( 'Versión instalada', 'geo-seo-suite' ); ?></th>
			<td><code><?php echo esc_html( GEO_SEO_VERSION ); ?></code></td>
		</tr>
		<tr>
			<th><?php esc_html_e( 'Repositorio de actualizaciones', 'geo-seo-suite' ); ?></th>
			<td><a href="<?php echo esc_url( GEO_SEO_UPDATE_REPO ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( GEO_SEO_UPDATE_REPO ); ?></a></td>
		</tr>
	</table>

	<p>
		<?php esc_html_e( 'Las actualizaciones se detectan automáticamente desde los Releases del repositorio de GitHub. Cuando haya una nueva versión disponible, aparecerá en Escritorio → Actualizaciones y en la pantalla de Plugins, igual que con cualquier plugin del directorio oficial.', 'geo-seo-suite' ); ?>
	</p>
	<p>
		<?php esc_html_e( 'El proceso completo para publicar una nueva versión está documentado en el archivo RELEASE_STEPS.md, en la raíz del repositorio del plugin.', 'geo-seo-suite' ); ?>
	</p>

	<h2><?php esc_html_e( 'Endpoints útiles', 'geo-seo-suite' ); ?></h2>
	<ul style="list-style:disc;margin-left:20px;">
		<li><a href="<?php echo esc_url( home_url( '/llms.txt' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( home_url( '/llms.txt' ) ); ?></a></li>
		<li><a href="<?php echo esc_url( home_url( '/llms-full.txt' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( home_url( '/llms-full.txt' ) ); ?></a></li>
		<li><a href="<?php echo esc_url( home_url( '/wp-sitemap.xml' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( home_url( '/wp-sitemap.xml' ) ); ?></a></li>
		<li><a href="<?php echo esc_url( home_url( '/robots.txt' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( home_url( '/robots.txt' ) ); ?></a></li>
	</ul>
</div>
