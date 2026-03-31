<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Shtr_Tasks_Controller extends Shtr_REST_Controller {

    protected $repo;
    protected $activity;

    public function __construct() {
        $this->repo = new Shtr_Tasks_Repository();
        $this->activity = new Shtr_Activity_Repository(); // Activity logger
    }

    public function register_routes() {

        register_rest_route(
            $this->namespace,
            '/projects/(?P<id>\d+)/tasks',
            [
                [
                    'methods'  => 'GET',
                    'callback' => [ $this, 'get_tasks' ],
                ]
            ]
        );

        register_rest_route(
            $this->namespace,
            '/tasks',
            [
                [
                    'methods'  => 'POST',
                    'callback' => [ $this, 'create_task' ],
                ]
            ]
        );

        register_rest_route(
            $this->namespace,
            '/tasks/(?P<id>\d+)',
            [
                [
                    'methods'  => 'PUT',
                    'callback' => [ $this, 'update_task' ],
                ],
                [
                    'methods'  => 'DELETE',
                    'callback' => [ $this, 'delete_task' ],
                ]
            ]
        );

        // route برای گرفتن activity های تسک
        register_rest_route(
            $this->namespace,
            '/tasks/(?P<id>\d+)/activity',
            [
                [
                    'methods'  => 'GET',
                    'callback' => [ $this, 'get_activity' ],
                ]
            ]
        );

    }

    public function get_tasks( $request ) {

        $project_id = intval( $request['id'] );

        $tasks = $this->repo->get_by_project( $project_id );

        return $this->success( $tasks );
    }

    public function create_task( $request ) {

        $title = sanitize_text_field( $request['title'] );
        $project_id = intval( $request['project_id'] );

        if ( empty( $title ) ) {
            return $this->error( 'Task title required' );
        }

        $task_id = $this->repo->insert([
            'project_id'  => $project_id,
            'title'       => $title,
            'description' => sanitize_textarea_field( $request['description'] ?? '' ),
            'status'      => 'todo',
            'position'    => 0,
            'assignee_id' => get_current_user_id(),
            'created_at'  => current_time( 'mysql' )
        ]);

        // ثبت لاگ ساخت تسک
        if ( $task_id ) {
            $this->activity->log(
                $task_id,
                get_current_user_id(),
                'created_task',
                [
                    'title' => $title
                ]
            );
        }

        return $this->success([
            'id' => $task_id
        ], 'Task created');
    }

    public function update_task( $request ) {

        $id = intval( $request['id'] );

        $data = [];

        // گرفتن اطلاعات قبلی تسک برای مقایسه
        $old_task = $this->repo->find( $id );

        if ( isset( $request['title'] ) ) {

            $new_title = sanitize_text_field( $request['title'] );
            $data['title'] = $new_title;

            if ( $old_task && $old_task['title'] !== $new_title ) {

                $this->activity->log(
                    $id,
                    get_current_user_id(),
                    'changed_title',
                    [
                        'from' => $old_task['title'],
                        'to'   => $new_title
                    ]
                );

            }
        }

        if ( isset( $request['description'] ) ) {

            $new_desc = sanitize_textarea_field( $request['description'] );
            $data['description'] = $new_desc;

            if ( $old_task && $old_task['description'] !== $new_desc ) {

                $this->activity->log(
                    $id,
                    get_current_user_id(),
                    'changed_description',
                    [
                        'from' => $old_task['description'],
                        'to'   => $new_desc
                    ]
                );

            }
        }

        if ( isset( $request['status'] ) ) {

            $new_status = sanitize_text_field( $request['status'] );
            $data['status'] = $new_status;

            if ( $old_task && $old_task['status'] !== $new_status ) {

                $this->activity->log(
                    $id,
                    get_current_user_id(),
                    'changed_status',
                    [
                        'from' => $old_task['status'],
                        'to'   => $new_status
                    ]
                );

            }
        }

        if ( isset( $request['position'] ) ) {
            $data['position'] = intval( $request['position'] );
        }

        $data['updated_at'] = current_time( 'mysql' );

        $this->repo->update( $id, $data );

        return $this->success([], 'Task updated');
    }

    public function delete_task( $request ) {

        $id = intval( $request['id'] );

        $this->repo->delete( $id );

        // ثبت لاگ حذف تسک
        $this->activity->log(
            $id,
            get_current_user_id(),
            'deleted_task',
            []
        );

        return $this->success([], 'Task deleted');
    }

    public function get_activity( $request ) {

        $task_id = intval( $request['id'] );

        $logs = $this->activity->get_by_task( $task_id );

        return $this->success( $logs );
    }

}
