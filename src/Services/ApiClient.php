<?php
namespace WPSC\Services;
use WPSC\Contracts\ApiClientInterface;
class ApiClient implements ApiClientInterface {
    public function send(array $payload): array {
        return ['success'=>true,'payload'=>$payload];
    }
}
