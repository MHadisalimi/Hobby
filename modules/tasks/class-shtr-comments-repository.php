<?php

class Shtr_Comments_Repository {

    private $table;

    public function __construct() {

        global $wpdb;

        $this->table = $wpdb->prefix . 'shtr_task_comments';

    }

    public function get_by_task($task_id) {

    global $wpdb;

    return $wpdb->get_results($wpdb->prepare(

        "SELECT 
            c.*,
            u.display_name,
            u.user_email
         FROM {$this->table} c
         LEFT JOIN {$wpdb->users} u
         ON u.ID = c.user_id
         WHERE c.task_id = %d
         ORDER BY c.created_at ASC",

        $task_id

    ));

}


    public function create($task_id, $user_id, $comment) {

        global $wpdb;

        $wpdb->insert(

            $this->table,

            [
                'task_id' => $task_id,
                'user_id' => $user_id,
                'comment' => $comment
            ]

        );

        return $wpdb->insert_id;

    }

}
