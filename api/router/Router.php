<?php

namespace router;

use Bramus\Router\Router as BramusRouter;

class Router {
    
    /**
     * Return the singleton instance of router
     * @return BramusRouter
     */
    public static function getInstance() {
        static $instance = null;
        $instance = new BramusRouter();
        return $instance;
    }
}