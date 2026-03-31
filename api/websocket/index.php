<?php
require __DIR__ . '/vendor/autoload.php';

use Ratchet\MessageComponentInterface;
use Ratchet\ConnectionInterface;

class ShtrWebSocket implements MessageComponentInterface {

    protected $clients;
    protected $users = [];

    public function __construct() {

        $this->clients = new \SplObjectStorage;

        echo "WebSocket Server started...\n";

    }

    public function onOpen(ConnectionInterface $conn) {

        $this->clients->attach($conn);

        echo "New connection: {$conn->resourceId}\n";

    }

    public function onMessage(ConnectionInterface $from, $msg) {

        $data = json_decode($msg);

        if(!$data){
            return;
        }

        /*
        USER JOIN (presence system)
        */
        if($data->type === "join"){

            $this->users[$from->resourceId] = [
                "user_id" => $data->user_id,
                "name" => $data->name,
                "project_id" => $data->project_id
            ];

            $this->broadcastPresence($data->project_id);

            return;
        }

        /*
        Mention notification
        */
        if($data->type === "mention_notification"){

            foreach ($this->clients as $client) {

                if ($from !== $client) {
                    $client->send(json_encode($data));
                }

            }

            return;
        }

        /*
        Activity stream
        */
        if($data->type === "activity"){

            foreach ($this->clients as $client) {

                if ($from !== $client) {
                    $client->send(json_encode($data));
                }

            }

            return;
        }

        /*
        Task events
        task_created
        task_updated
        task_deleted
        status_changed
        task_assigned
        comment_added
        */

        foreach ($this->clients as $client) {

            if ($from !== $client) {

                $client->send($msg);

            }

        }

    }

    private function broadcastPresence($project_id){

        $online = [];

        foreach($this->users as $user){

            if($user["project_id"] == $project_id){

                $online[] = [
                    "id"=>$user["user_id"],
                    "name"=>$user["name"]
                ];

            }

        }

        $payload = json_encode([
            "type"=>"presence_update",
            "project_id"=>$project_id,
            "users"=>$online
        ]);

        foreach($this->clients as $client){

            $client->send($payload);

        }

    }

    public function onClose(ConnectionInterface $conn) {

        unset($this->users[$conn->resourceId]);

        $this->clients->detach($conn);

        echo "Connection {$conn->resourceId} closed\n";

    }

    public function onError(ConnectionInterface $conn, \Exception $e) {

        echo "Error: {$e->getMessage()}\n";

        $conn->close();

    }

}

$server = \Ratchet\App::factory('localhost', 8080);

$server->route('/shtr', new ShtrWebSocket);

$server->run();
