<?php

if ( ! defined('ABSPATH') ) exit;

class Shtr_Tasks_Module {

    public function init(){

        require_once SHTR_PATH . 'modules/tasks/class-shtr-tasks-repository.php';
        require_once SHTR_PATH . 'modules/tasks/class-shtr-tasks-controller.php';

        require_once SHTR_PATH . 'modules/tasks/class-shtr-members-repository.php';
        require_once SHTR_PATH . 'modules/tasks/class-shtr-members-controller.php';

        require_once SHTR_PATH . 'modules/tasks/class-shtr-activity-repository.php';
        require_once SHTR_PATH . 'modules/tasks/class-shtr-activity-controller.php';

        require_once __DIR__ . '/class-shtr-comments-repository.php';
        require_once __DIR__ . '/class-shtr-comments-controller.php';

        $tasks = new Shtr_Tasks_Controller();
        $members = new Shtr_Members_Controller();
        $activity = new Shtr_Activity_Controller();
        $comments = new Shtr_Comments_Controller();

        add_action('rest_api_init', [$tasks,'register_routes']);
        add_action('rest_api_init', [$members,'register_routes']);
        add_action('rest_api_init', [$activity,'register_routes']);
        add_action('rest_api_init', [$comments,'register_routes']);

        /*
        Register Task Meta
        */
        add_action('init', [$this, 'register_task_meta']);

    }

    /**
     * Register task meta fields
     */
    public function register_task_meta(){

        register_post_meta('shtr_task', 'assignee_id', [
            'type' => 'integer',
            'single' => true,
            'show_in_rest' => true,
            'sanitize_callback' => 'absint',
            'auth_callback' => function(){
                return current_user_can('edit_posts');
            }
        ]);

    }

}
