<?php

if ( ! defined('ABSPATH') ) exit;

class Shtr_Members_Repository {

    private $table;

    public function __construct(){

        global $wpdb;

        $this->table = $wpdb->prefix . 'shtr_task_members';

    }

    public function assign($task_id,$user_id){

        global $wpdb;

        $wpdb->insert(
            $this->table,
            [
                'task_id'=>$task_id,
                'user_id'=>$user_id
            ]
        );

    }

    public function remove($task_id,$user_id){

        global $wpdb;

        $wpdb->delete(
            $this->table,
            [
                'task_id'=>$task_id,
                'user_id'=>$user_id
            ]
        );

    }

    public function get_by_task($task_id){

        global $wpdb;

        $results = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT u.ID,u.display_name,u.user_email
                 FROM {$this->table} tm
                 JOIN {$wpdb->users} u
                 ON tm.user_id = u.ID
                 WHERE tm.task_id=%d",
                $task_id
            )
        );

        foreach($results as &$user){

            $user->avatar = get_avatar_url($user->ID);

        }

        return $results;

    }

}
