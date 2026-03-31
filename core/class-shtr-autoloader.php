<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Shtr_Autoloader {

    public static function register() {
        spl_autoload_register( [ __CLASS__, 'autoload' ] );
    }

    public static function autoload( $class ) {

        // Only load our plugin classes
        if ( strpos( $class, 'Shtr_' ) !== 0 ) {
            return;
        }

        $class = strtolower( str_replace( 'Shtr_', 'class-shtr-', $class ) );
        $class = str_replace( '_', '-', $class );

        $paths = [
            'core/',
            'admin/',
            'public/',
            'api/rest/',
            'modules/common/',
            'modules/projects/',
            'modules/tasks/',
            'modules/kanban/',
        ];

        foreach ( $paths as $path ) {
            $file = SHTR_PLUGIN_DIR . $path . $class . '.php';

            if ( file_exists( $file ) ) {
                require_once $file;
                return;
            }
        }
    }
}

// Register autoloader immediately
Shtr_Autoloader::register();
