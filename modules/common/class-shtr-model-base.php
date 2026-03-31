<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Shtr_Model_Base {

    protected $table;

    protected $primary_key = 'id';

    public function __construct( $table ) {

        global $wpdb;

        $this->table = $wpdb->prefix . $table;
    }

    public function insert( $data ) {

        global $wpdb;

        $wpdb->insert(
            $this->table,
            $data
        );

        return $wpdb->insert_id;
    }

    public function update( $id, $data ) {

        global $wpdb;

        return $wpdb->update(
            $this->table,
            $data,
            [
                $this->primary_key => $id
            ]
        );
    }

    public function delete( $id ) {

        global $wpdb;

        return $wpdb->delete(
            $this->table,
            [
                $this->primary_key => $id
            ]
        );
    }

    public function find( $id ) {

        global $wpdb;

        return $wpdb->get_row(
            $wpdb->prepare(
                "SELECT * FROM {$this->table} WHERE {$this->primary_key} = %d",
                $id
            ),
            ARRAY_A
        );
    }

    public function all() {

        global $wpdb;

        return $wpdb->get_results(
            "SELECT * FROM {$this->table} ORDER BY id DESC",
            ARRAY_A
        );
    }

    public function where( $column, $value ) {

        global $wpdb;

        return $wpdb->get_results(
            $wpdb->prepare(
                "SELECT * FROM {$this->table} WHERE {$column} = %s",
                $value
            ),
            ARRAY_A
        );
    }

}
