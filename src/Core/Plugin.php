<?php
namespace WPSC\Core;
use WPSC\Admin\SettingsPage;
use WPSC\Api\RestController;
class Plugin {
    public function boot(): void {
        add_action('admin_menu', [$this,'registerAdmin']);
        add_action('rest_api_init', function () {
            (new RestController())->registerRoutes();
        });
    }
    public function registerAdmin(): void {
        (new SettingsPage())->register();
    }
}
