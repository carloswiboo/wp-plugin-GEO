<?php
/**
 * Plugin Name:       GEO SEO Suite
 * Plugin URI:         https://github.com/carloswiboo/wp-plugin-GEO
 * Description:        Prepara el sitio para buscadores tradicionales (SEO) y para motores de IA generativa (GEO): datos estructurados, control de bots de IA, llms.txt, sitemap y más.
 * Version:             1.0.1
 * Requires at least:  6.0
 * Requires PHP:        7.4
 * Author:              Carlos Francisco Estrada - Wiboo
 * Author URI:          https://wiboo.com.mx/
 * License:             GPL-2.0-or-later
 * License URI:         https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:         geo-seo-suite
 * Update URI:          https://github.com/carloswiboo/wp-plugin-GEO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Salir si se accede directamente.
}

define( 'GEO_SEO_VERSION', '1.0.1' );
define( 'GEO_SEO_FILE', __FILE__ );
define( 'GEO_SEO_DIR', plugin_dir_path( __FILE__ ) );
define( 'GEO_SEO_URL', plugin_dir_url( __FILE__ ) );
define( 'GEO_SEO_BASENAME', plugin_basename( __FILE__ ) );

/**
 * Repo de GitHub usado para las actualizaciones automáticas.
 * Cambiar TU-USUARIO-GITHUB por el usuario/organización real antes del primer release.
 * Ver RELEASE_STEPS.md para el proceso completo.
 */
define( 'GEO_SEO_UPDATE_REPO', 'https://github.com/carloswiboo/wp-plugin-GEO/' );

require GEO_SEO_DIR . 'includes/updater/plugin-update-checker/plugin-update-checker.php';

use YahnisElsts\PluginUpdateChecker\v5\PucFactory;

$geo_seo_update_checker = PucFactory::buildUpdateChecker(
	GEO_SEO_UPDATE_REPO,
	GEO_SEO_FILE,
	'geo-seo-suite'
);
$geo_seo_update_checker->getVcsApi()->enableReleaseAssets();

require GEO_SEO_DIR . 'includes/class-plugin.php';

register_activation_hook( GEO_SEO_FILE, array( 'Geo_Seo\\Activator', 'activate' ) );
register_deactivation_hook( GEO_SEO_FILE, array( 'Geo_Seo\\Activator', 'deactivate' ) );

Geo_Seo\Plugin::instance();
