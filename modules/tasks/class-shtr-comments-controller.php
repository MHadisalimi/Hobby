<?php

class Shtr_Comments_Controller extends Shtr_REST_Controller {

    private $repo;

    public function __construct() {

        $this->repo = new Shtr_Comments_Repository();

    }

    public function register_routes() {

        register_rest_route('shtr/v1', '/tasks/(?P<id>\d+)/comments', [

            [
                'methods' => 'GET',
                'callback' => [$this, 'get_comments']
            ],

            [
                'methods' => 'POST',
                'callback' => [$this, 'create_comment']
            ]

        ]);

    }

    public function get_comments($request) {

        $task_id = (int) $request['id'];

        return $this->success(

            $this->repo->get_by_task($task_id)

        );

    }

    public function create_comment($request) {

        $task_id = (int) $request['id'];

        $comment = sanitize_text_field($request['comment']);

        $user_id = get_current_user_id();

        $id = $this->repo->create($task_id, $user_id, $comment);

        return $this->success([

            'id' => $id

        ]);

        public function create_comment($request) {

    $task_id = (int) $request['id'];

    $comment = sanitize_textarea_field($request['comment']);

    $user_id = get_current_user_id();

    $id = $this->repo->create($task_id, $user_id, $comment);

    // detect mentions

    preg_match_all('/@([a-zA-Z0-9_]+)/', $comment, $matches);

    if (!empty($matches[1])) {

        foreach ($matches[1] as $username) {

            $user = get_user_by('login', $username);

            if ($user) {

                do_action(
                    'shtr_user_mentioned',
                    $user->ID,
                    $task_id,
                    $comment
                );

            }

        }

    }

    return $this->success([
        'id' => $id
    ]);

}


    }

}
