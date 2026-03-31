<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Shtr_Projects_Controller extends Shtr_REST_Controller {

    protected $repo;

    public function __construct() {
        $this->repo = new Shtr_Projects_Repository();
    }

    public function register_routes() {

        register_rest_route(
            $this->namespace,
            '/projects',
            [
                [
                    'methods'  => 'GET',
                    'callback' => [ $this, 'get_projects' ],
                ],
                [
                    'methods'  => 'POST',
                    'callback' => [ $this, 'create_project' ],
                ]
            ]
        );

        register_rest_route(
            $this->namespace,
            '/projects/(?P<id>\d+)',
            [
                [
                    'methods'  => 'GET',
                    'callback' => [ $this, 'get_project' ],
                ],
                [
                    'methods'  => 'DELETE',
                    'callback' => [ $this, 'delete_project' ],
                ]
            ]
        );
    }

    public function get_projects() {

        $projects = $this->repo->all();

        return $this->success( $projects );
    }

    public function get_project( $request ) {

        $id = intval( $request['id'] );

        $project = $this->repo->find( $id );

        if ( ! $project ) {
            return $this->error( 'Project not found', 404 );
        }

        return $this->success( $project );
    }

    public function create_project( $request ) {

        $name = sanitize_text_field( $request['name'] );
        $description = sanitize_textarea_field( $request['description'] ?? '' );

        if ( empty( $name ) ) {
            return $this->error( 'Project name required' );
        }

        $project_id = $this->repo->insert([
            'name'        => $name,
            'description' => $description,
            'owner_id'    => get_current_user_id(),
            'created_at'  => current_time( 'mysql' )
        ]);

        return $this->success([
            'id' => $project_id
        ], 'Project created');
    }

    public function delete_project( $request ) {

        $id = intval( $request['id'] );

        $this->repo->delete( $id );

        return $this->success([], 'Project deleted');
    }

}
