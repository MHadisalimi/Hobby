<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Shtr_Projects_Module {

    public function __construct() {

        add_action(
            'rest_api_init',
            [ $this, 'register_rest' ]
        );

    }

    public function register_rest() {

        $controller = new Shtr_Projects_Controller();
        $controller->register_routes();

    }

}
