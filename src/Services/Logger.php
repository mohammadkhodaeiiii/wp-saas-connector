<?php
namespace WPSC\Services;
class Logger {
    public function log(string $message,array $context=[]): void {
        error_log('[WPSC] '.$message.' '.wp_json_encode($context));
    }
}
