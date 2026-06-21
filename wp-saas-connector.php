<?php
/**
 * Plugin Name: WP SaaS Connector
 * Version: 1.0.0
 */
if (!defined('ABSPATH')) exit;
require_once __DIR__ . '/vendor/autoload.php';
$plugin = new WPSC\Core\Plugin();
$plugin->boot();
