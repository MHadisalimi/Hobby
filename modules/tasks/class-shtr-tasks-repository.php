<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Shtr_Tasks_Repository extends Shtr_Model_Base {

    public function __construct() {
        parent::__construct( 'shtr_tasks' );
    }

    public function get_by_project( $project_id ) {

        global $wpdb;

        return $wpdb->get_results(
            $wpdb->prepare(
                "SELECT * FROM {$this->table} WHERE project_id = %d ORDER BY position ASC",
                $project_id
            ),
            ARRAY_A
        );
    }

}
