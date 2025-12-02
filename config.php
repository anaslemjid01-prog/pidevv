<?php

class Database {

    public static function connect()
    {
        try {
            $conn = new PDO(
                "mysql:host=localhost;dbname=reclamations;charset=utf8",
                "root",
                ""
            );

            // Enable exceptions for errors
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Fetch associative arrays by default
            $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

            return $conn;

        } catch (PDOException $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }
}
