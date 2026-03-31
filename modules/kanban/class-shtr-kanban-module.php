<?php

if ( ! defined('ABSPATH') ) exit;

class Shtr_Kanban_Module {

    public function init() {

        /* =========================
           LOAD LABEL CLASSES
        ========================= */

        require_once SHTR_PATH . 'modules/kanban/class-shtr-labels-repository.php';
        require_once SHTR_PATH . 'modules/kanban/class-shtr-labels-controller.php';

        $labels = new Shtr_Labels_Controller();

        add_action(
            'rest_api_init',
            [$labels,'register_routes']
        );

    }

}
