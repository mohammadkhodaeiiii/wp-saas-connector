<?php
namespace WPSC\Admin;
class SettingsPage {
    public function register(): void {
        add_menu_page('SaaS Connector','SaaS Connector','manage_options','wpsc',[$this,'render']);
    }
    public function render(): void { echo '<div class="wrap"><h1>SaaS Connector</h1></div>'; }
}
