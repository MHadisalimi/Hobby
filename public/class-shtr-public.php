<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Shtr_Public {

    public function __construct() {

        add_action(
            'wp_enqueue_scripts',
            [ $this, 'enqueue_scripts' ]
        );

        add_shortcode(
            'shtr_kanban',
            [ $this, 'render_kanban_board' ]
        );
        add_action('init', [$this, 'register_shortcodes']);
        add_action('wp_enqueue_scripts', [$this, 'enqueue_styles']);

    }

    /**
     * Enqueue Kanban assets
     */
    public function enqueue_scripts() {

        wp_enqueue_style(
            'shtr-kanban-css',
            SHTR_PLUGIN_URL . 'assets/css/kanban.css',
            [],
            SHTR_PLUGIN_VERSION
        );

        wp_enqueue_script(
            'shtr-kanban-js',
            SHTR_PLUGIN_URL . 'assets/js/kanban.js',
            [],
            SHTR_PLUGIN_VERSION,
            true
        );

        wp_localize_script(
            'shtr-kanban-js',
            'shtr_kanban',
            [
                'api_url' => esc_url_raw( rest_url( 'shtr/v1' ) ),
                'nonce'   => wp_create_nonce( 'wp_rest' ),
                'project_id' => get_the_ID()
            ]
        );
    }

    /**
     * Render Kanban Board
     */
    public function render_kanban_board() {

        ob_start();

        include SHTR_PLUGIN_PATH . 'public/views/kanban-board.php';
        include plugin_dir_path(__FILE__) . 'views/app-shell.php';


        return ob_get_clean();
    }

    public function render_app() {

    ob_start();

    include plugin_dir_path(__FILE__) . 'views/app-shell.php';

    return ob_get_clean();

}

public function register_shortcodes() {

    add_shortcode('shtr_app', [$this, 'render_app']);

}

public function enqueue_styles() {
    wp_enqueue_style(
        'shtr-kanban',
        plugin_dir_url(__FILE__) . '../assets/css/kanban.css',
        [],
        time()
    );
}


}
