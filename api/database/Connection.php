<?php

namespace api\database;

abstract class Connection {

    private $connection;

    /**
     * Return the database connection
     */
    public static function getConnection() {
        if (!isset(self::$connection)) {

        }

        return self::$connection;
    }
}