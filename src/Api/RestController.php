<?php
namespace WPSC\Api;
use WP_REST_Server;
class RestController {
    public function registerRoutes(): void {
        register_rest_route('wpsc/v1','/send',[
            'methods'=>WP_REST_Server::CREATABLE,
            'callback'=>[$this,'sendData'],
            'permission_callback'=>'__return_true'
        ]);
    }
    public function sendData($request) {
        $client = new \WPSC\Services\ApiClient();
        return $client->send($request->get_json_params());
    }
}
