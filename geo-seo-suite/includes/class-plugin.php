<?php
namespace Geo_Seo;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once GEO_SEO_DIR . 'includes/class-activator.php';
require_once GEO_SEO_DIR . 'includes/class-settings.php';

require_once GEO_SEO_DIR . 'includes/modules/class-meta-module.php';
require_once GEO_SEO_DIR . 'includes/modules/class-schema-module.php';
require_once GEO_SEO_DIR . 'includes/modules/class-sitemap-module.php';
require_once GEO_SEO_DIR . 'includes/modules/class-robots-module.php';
require_once GEO_SEO_DIR . 'includes/modules/class-llms-txt-module.php';
require_once GEO_SEO_DIR . 'includes/modules/class-readability-module.php';
require_once GEO_SEO_DIR . 'includes/modules/class-redirects-module.php';
require_once GEO_SEO_DIR . 'includes/modules/class-compat-module.php';

require_once GEO_SEO_DIR . 'includes/admin/class-admin-menu.php';
require_once GEO_SEO_DIR . 'includes/admin/class-post-meta-box.php';

/**
 * Bootstrap principal: arranca todos los módulos del plugin.
 */
final class Plugin {

	private static $instance = null;

	/** @var array<string,object> */
	private $modules = array();

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		add_action( 'plugins_loaded', array( $this, 'load_textdomain' ) );
		add_action( 'plugins_loaded', array( $this, 'init_modules' ) );
	}

	public function load_textdomain() {
		load_plugin_textdomain( 'geo-seo-suite', false, dirname( GEO_SEO_BASENAME ) . '/languages' );
	}

	public function init_modules() {
		$this->modules['meta']        = new Modules\Meta_Module();
		$this->modules['schema']      = new Modules\Schema_Module();
		$this->modules['sitemap']     = new Modules\Sitemap_Module();
		$this->modules['robots']      = new Modules\Robots_Module();
		$this->modules['llms_txt']    = new Modules\Llms_Txt_Module();
		$this->modules['readability'] = new Modules\Readability_Module();
		$this->modules['redirects']   = new Modules\Redirects_Module();
		$this->modules['compat']      = new Modules\Compat_Module();

		if ( is_admin() ) {
			new Admin\Admin_Menu( $this->modules );
			new Admin\Post_Meta_Box();
		}
	}

	public function get_module( $key ) {
		return isset( $this->modules[ $key ] ) ? $this->modules[ $key ] : null;
	}
}
