<?php

if ( ! defined('ABSPATH') ) exit;

class Shtr_Labels_Controller extends Shtr_REST_Controller {

    private $repo;

    public function __construct() {

        $this->repo = new Shtr_Labels_Repository();

    }

    public function register_routes() {

        register_rest_route('shtr/v1','/labels',[

            'methods'=>'GET',
            'callback'=>[$this,'get_labels']

        ]);

        register_rest_route('shtr/v1','/labels',[

            'methods'=>'POST',
            'callback'=>[$this,'create_label']

        ]);

    }

    public function get_labels() {

        return $this->success(
            $this->repo->all()
        );

    }

    public function create_label($req){

        $data = [

            'name'=>$req['name'],
            'color'=>$req['color']

        ];

        $id = $this->repo->create($data);

        return $this->success(['id'=>$id]);

    }

}
