<?php
namespace WPSC\Contracts;
interface ApiClientInterface {
    public function send(array $payload): array;
}
