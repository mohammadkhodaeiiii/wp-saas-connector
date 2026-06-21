<?php
namespace WPSC\Providers;
use WPSC\Core\Container;
use WPSC\Services\ApiClient;
use WPSC\Contracts\ApiClientInterface;
class ApiServiceProvider {
    public function register(Container $container): void {
        $container->bind(ApiClientInterface::class, fn()=>new ApiClient());
    }
}
