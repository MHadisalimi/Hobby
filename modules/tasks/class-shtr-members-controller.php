<?php

if ( ! defined('ABSPATH') ) exit;

class Shtr_Members_Controller extends Shtr_REST_Controller {

    private $repo;

    public function __construct(){

        $this->repo = new Shtr_Members_Repository();

    }

    public function register_routes(){

        register_rest_route('shtr/v1','/tasks/(?P<id>\d+)/members',[

            'methods'=>'GET',
            'callback'=>[$this,'get_members']

        ]);

        register_rest_route('shtr/v1','/tasks/(?P<id>\d+)/members',[

            'methods'=>'POST',
            'callback'=>[$this,'assign_member']

        ]);

        register_rest_route('shtr/v1','/tasks/(?P<id>\d+)/members/(?P<user>\d+)',[

            'methods'=>'DELETE',
            'callback'=>[$this,'remove_member']

        ]);

    }

    public function get_members($req){

        $task = $req['id'];

        return $this->success(
            $this->repo->get_by_task($task)
        );

    }

    public function assign_member($req){

        $task = $req['id'];
        $user = $req['user_id'];

        $this->repo->assign($task,$user);

        return $this->success(['assigned'=>true]);

    }

    public function remove_member($req){

        $this->repo->remove(
            $req['id'],
            $req['user']
        );

        return $this->success(['removed'=>true]);

    }

}
