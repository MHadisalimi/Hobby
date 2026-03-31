<?php
/**
 * Plugin Name: Salimi Hobby Tech Report
 * Description: Advanced Project Management System (Projects, Tasks, Kanban)
 * Version: 0.1.0
 * Author: Hadi Salimi
 * Text Domain: salimi-tech-report
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/*
|--------------------------------------------------------------------------
| Plugin Constants
|--------------------------------------------------------------------------
*/
define( 'SHTR_VERSION', '0.1.0' );
define( 'SHTR_PLUGIN_FILE', __FILE__ );
define( 'SHTR_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'SHTR_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

/*
|--------------------------------------------------------------------------
| Core Requirements
|--------------------------------------------------------------------------
*/
require_once SHTR_PLUGIN_DIR . 'core/class-shtr-autoloader.php';
require_once SHTR_PLUGIN_DIR . 'core/class-shtr-plugin.php';

/*
|--------------------------------------------------------------------------
| Activation / Deactivation Hooks
|--------------------------------------------------------------------------
*/
register_activation_hook( __FILE__, [ 'Shtr_Activator', 'activate' ] );
register_deactivation_hook( __FILE__, [ 'Shtr_Deactivator', 'deactivate' ] );
require_once plugin_dir_path(__FILE__) . 'modules/common/class-shtr-rest-controller.php';

new Shtr_REST_Controller();

/*
|--------------------------------------------------------------------------
| Run Plugin
|--------------------------------------------------------------------------
*/
function shtr_run_plugin() {
    $plugin = new Shtr_Plugin();
    $plugin->run();
}
shtr_run_plugin();
