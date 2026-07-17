<?php

use app\config\database\DatabaseConnection;

class DatabaseReader
{
    public static function getTables()
    {
        $db = new DatabaseConnection();
        $connection = $db->connection();

        $sql = "SHOW TABLES";
        $stmt = $connection->prepare($sql);
        $stmt->execute();

        $tables = [];
        $rows = $stmt->fetchAll();

        foreach ($rows as $row) {
            $tables[] = array_values($row)[0];
        }

        return $tables;
    }

    public static function getColumns($table)
    {
        if (!$table) {
            return [];
        }

        $db = new DatabaseConnection();
        $connection = $db->connection();

        $sql = "SHOW COLUMNS FROM `{$table}`";
        $stmt = $connection->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }
}
