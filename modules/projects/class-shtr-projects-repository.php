<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Shtr_Projects_Repository extends Shtr_Model_Base {

    public function __construct() {
        parent::__construct( 'shtr_projects' );
    }

    public function get_by_owner( $user_id ) {
        return $this->where( 'owner_id', $user_id );
    }

}
