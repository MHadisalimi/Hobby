<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Shtr_Plugin {

    protected $loader;

    public function __construct() {
        $this->loader = new Shtr_Loader();

        $this->load_dependencies();
        $this->define_admin_hooks();
        $this->define_public_hooks();
        $this->define_api_hooks();
    }

    private function load_dependencies() {

        // Core lifecycle
        require_once SHTR_PLUGIN_DIR . 'core/class-shtr-activator.php';
        require_once SHTR_PLUGIN_DIR . 'core/class-shtr-deactivator.php';

        // Admin & Public
        require_once SHTR_PLUGIN_DIR . 'admin/class-shtr-admin.php';
        require_once SHTR_PLUGIN_DIR . 'public/class-shtr-public.php';

        // REST Router
        require_once SHTR_PLUGIN_DIR . 'api/rest/class-shtr-rest-router.php';

        // Common module base
        require_once SHTR_PLUGIN_DIR . 'modules/common/class-shtr-rest-controller.php';
        require_once SHTR_PLUGIN_DIR . 'modules/common/class-shtr-model-base.php';

        // Phase 1 modules
        require_once SHTR_PLUGIN_DIR . 'modules/projects/class-shtr-projects-module.php';
        require_once SHTR_PLUGIN_DIR . 'modules/tasks/class-shtr-tasks-module.php';
        require_once SHTR_PLUGIN_DIR . 'modules/kanban/class-shtr-kanban-module.php';

        new Shtr_Projects_Module();
        new Shtr_Tasks_Module();
        new Shtr_Kanban_Module();


    }

    private function define_admin_hooks() {
        $admin = new Shtr_Admin();

        $this->loader->add_action(
            'admin_menu',
            $admin,
            'register_menu'
        );

        $this->loader->add_action(
            'admin_enqueue_scripts',
            $admin,
            'enqueue_assets'
        );
    }

    private function define_public_hooks() {
        $public = new Shtr_Public();

        $this->loader->add_action(
            'wp_enqueue_scripts',
            $public,
            'enqueue_assets'
        );

        $this->loader->add_shortcode(
            'shtr_workspace',
            $public,
            'render_app_shell'
        );
    }

    private function define_api_hooks() {
        $router = new Shtr_Rest_Router();

        $this->loader->add_action(
            'rest_api_init',
            $router,
            'register_routes'
        );
    }

    public function run() {
        $this->loader->run();
    }
}
