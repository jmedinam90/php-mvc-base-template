<?php

namespace app\helpers;

use app\config\database\DatabaseConnection;

class DaoHelper
{
    public static function buildWhereDateRange($opts)
    {
        $where = [];
        $params = [];

        $from = isset($opts["from"]) ? trim((string) $opts["from"]) : "";
        $to   = isset($opts["to"]) ? trim((string) $opts["to"]) : "";

        if ($from !== "") {
            $where[] = "fechaRegistro >= :fr_from";
            $params[":fr_from"] = [$from, \PDO::PARAM_STR];
        }

        if ($to !== "") {
            $where[] = "fechaRegistro <= :fr_to";
            $params[":fr_to"] = [$to, \PDO::PARAM_STR];
        }

        return [
            "where" => $where,
            "params" => $params
        ];
    }

    public static function buildOrderBy($opts)
    {
        $field = (string) $opts["field"];
        $type  = strtoupper((string) ($opts["type"] ?? "ASC"));

        if ($type !== "DESC") {
            $type = "ASC";
        }

        return [
            "sql" => " ORDER BY " . $field . " " . $type
        ];
    }

    public static function buildLimitOffset($opts)
    {
        if (!isset($opts["limit"])) {
            return ["sql" => ""];
        }

        $limit = (int) $opts["limit"];

        if ($limit <= 0) {
            return ["sql" => ""];
        }

        $sql = " LIMIT " . $limit;

        if (isset($opts["offset"])) {
            $offset = (int) $opts["offset"];

            if ($offset < 0) {
                return ["sql" => ""];
            }

            $sql .= " OFFSET " . $offset;
        }

        return ["sql" => $sql];
    }

    public static function selectCurrentDateTime($connect = null)
    {
        $tmp = "";

        $isOwned = false;
        $cnx = $connect;

        if ($cnx === null) {
            $db = new DatabaseConnection();
            $cnx = $db->connection();
            $isOwned = true;
        }

        $stmt = $cnx->prepare("SELECT NOW() AS fechaActual");

        if ($stmt === false) {
            if ($isOwned) {
                $cnx = null;
            }

            return $tmp;
        }

        if ($stmt->execute()) {
            $row = $stmt->fetch(\PDO::FETCH_ASSOC);
            $tmp = $row["fechaActual"] ?? null;
        }

        if ($isOwned) {
            $cnx = null;
        }

        return $tmp;
    }
}
