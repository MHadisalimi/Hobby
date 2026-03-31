<?php

if ( ! defined('ABSPATH') ) exit;

class Shtr_Labels_Repository extends Shtr_Model_Base {

    protected $table;

    public function __construct() {

        global $wpdb;

        $this->table = $wpdb->prefix . 'shtr_labels';

        parent::__construct($this->table);

    }

}
