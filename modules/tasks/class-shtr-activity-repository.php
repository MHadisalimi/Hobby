<?php

if (!defined('ABSPATH')) exit;

class Shtr_Activity_Repository {

    private $table;

    public function __construct() {

        global $wpdb;

        $this->table = $wpdb->prefix . 'shtr_task_activity';

    }

    public function log($task_id, $user_id, $action, $meta = null) {

        global $wpdb;

        $wpdb->insert(
            $this->table,
            [
                'task_id' => $task_id,
                'user_id' => $user_id,
                'action'  => $action,
                'meta'    => maybe_serialize($meta)
            ]
        );

    }

    public function get_logs($task_id) {

        global $wpdb;

        $rows = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT 
                    a.id,
                    a.action,
                    a.meta,
                    a.created_at,
                    u.display_name
                 FROM {$this->table} a
                 LEFT JOIN {$wpdb->users} u
                    ON u.ID = a.user_id
                 WHERE task_id = %d
                 ORDER BY id DESC",
                 $task_id
            )
        );

        foreach ($rows as &$row) {
            $row->meta = maybe_unserialize($row->meta);
        }

        return $rows;
    }
}
