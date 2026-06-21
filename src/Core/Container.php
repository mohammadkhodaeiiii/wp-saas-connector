<?php
namespace WPSC\Core;
class Container {
    private array $bindings=[];
    public function bind(string $abstract, callable $factory): void {$this->bindings[$abstract]=$factory;}
    public function make(string $abstract){return ($this->bindings[$abstract])($this);}
}
