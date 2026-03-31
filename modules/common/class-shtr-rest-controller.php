<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Shtr_REST_Controller {

    protected $namespace = 'shtr/v1';

    public function __construct() {
        add_action('rest_api_init', [$this, 'register_routes']);
    }

    /**
     * Register REST Routes
     */
    public function register_routes() {

        register_rest_route($this->namespace, '/users', [
            'methods'  => 'GET',
            'callback' => [$this, 'search_users'],
            'permission_callback' => function () {
                return is_user_logged_in();
            }
        ]);

    }

    /**
     * Smart Mentions + Assignee Users
     * Endpoint:
     * /wp-json/shtr/v1/users?search=ha
     */
    public function search_users($request) {

        $search = sanitize_text_field($request->get_param('search'));

        $args = [
            'number' => 10
        ];

        if(!empty($search)){

            $args['search'] = '*' . esc_attr($search) . '*';

            $args['search_columns'] = [
                'user_login',
                'display_name'
            ];

        }

        $users = get_users($args);

        $result = [];

        foreach ($users as $user) {

            $result[] = [
                'id'       => $user->ID,
                'username' => $user->user_login,
                'name'     => $user->display_name,
                'avatar'   => get_avatar_url($user->ID, ['size' => 48])
            ];

        }

        return $this->success($result);
    }

    /**
     * Success Response
     */
    protected function success( $data = [], $message = 'Success', $code = 200 ) {

        return new WP_REST_Response(
            [
                'success' => true,
                'message' => $message,
                'data'    => $data,
            ],
            $code
        );
    }

    /**
     * Error Response
     */
    protected function error( $message = 'Error', $code = 400, $data = [] ) {

        return new WP_REST_Response(
            [
                'success' => false,
                'message' => $message,
                'data'    => $data,
            ],
            $code
        );
    }

    protected function get_param( $request, $key, $default = null ) {

        if ( isset( $request[$key] ) ) {
            return sanitize_text_field( $request[$key] );
        }

        return $default;
    }

    protected function current_user_id() {
        return get_current_user_id();
    }

}
