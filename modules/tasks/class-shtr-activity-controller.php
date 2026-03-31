<?php

if (!defined('ABSPATH')) exit;

class Shtr_Activity_Controller extends Shtr_REST_Controller {

    private $repo;

    public function __construct() {

        $this->repo = new Shtr_Activity_Repository();

    }

    public function register_routes() {

        register_rest_route('shtr/v1', '/tasks/(?P<id>\d+)/activity', [
            'methods'  => 'GET',
            'callback' => [$this, 'get_logs']
        ]);

    }

    public function get_logs($req) {

        $task_id = $req['id'];

        return $this->success(
            $this->repo->get_logs($task_id)
        );

    }
}
