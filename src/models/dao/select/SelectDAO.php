<?php

namespace app\models\dao\select;

use app\config\database\DatabaseConnection;

class SelectDAO
{
    private $cnx;
    private $db;

    public function __construct()
    {
        $this->db = new DatabaseConnection();
    }

    private function getConnection($connect = null)
    {
        if ($connect !== null) {
            return [$connect, false]; // conexión externa
        }
        return [$this->db->connection(), true]; // conexión propia
    }

    private function releaseConnection($isOwned)
    {
        if ($isOwned) {
            $this->cnx = null;
        }
    }

    public function selectDAO($params = [], $connect = null, $opts = [], $debug = false)
    {
        $rspt = ["status" => "error", "msj" => "", "totalCount" => 0, "data" => null];

        try {
            [$this->cnx, $isOwned] = $this->getConnection($connect);

            if (empty($params)) {
                throw new \Exception("La consulta no contiene parámetros");
            }

            if (empty($params["fields"])) {
                throw new \Exception("La consulta no contiene fields");
            }

            if (empty($params["tables"])) {
                throw new \Exception("La consulta no contiene tables");
            }

            $sql = "SELECT " . trim($params["fields"]);
            $sql .= " FROM " . trim($params["tables"]);

            if (!empty($params["conditions"])) {
                $sql .= " WHERE " . trim($params["conditions"]);
            }

            if (!empty($params["groups"])) {
                $sql .= " GROUP BY " . trim($params["groups"]);
            }

            if (!empty($params["orders"])) {
                $sql .= " ORDER BY " . trim($params["orders"]);
            }

            // PAGINACIÓN
            if (!empty($opts["pagination"])) {
                $limit  = (int) ($opts["pagination"]["limit"] ?? 0);
                $offset = (int) ($opts["pagination"]["offset"] ?? 0);

                if ($limit > 0 && $offset >= 0) {
                    $sql .= " LIMIT :limit OFFSET :offset";
                }
            }

            if ($debug === true) {
                var_dump($sql);
            }

            $stmt = $this->cnx->prepare($sql);

            if ($stmt === false) {
                throw new \Exception("No se pudo preparar la consulta");
            }

            // BINDINGS
            if (!empty($params["bindings"])) {
                foreach ($params["bindings"] as $key => $binding) {
                    if (!isset($binding["value"])) {
                        continue;
                    }

                    $type = $binding["type"] ?? \PDO::PARAM_STR;
                    $stmt->bindValue($key, $binding["value"], $type);
                }
            }

            // PAGINACIÓN BIND
            if (!empty($opts["pagination"])) {
                $limit  = (int) ($opts["pagination"]["limit"] ?? 0);
                $offset = (int) ($opts["pagination"]["offset"] ?? 0);

                if ($limit > 0 && $offset >= 0) {
                    $stmt->bindValue(":limit", $limit, \PDO::PARAM_INT);
                    $stmt->bindValue(":offset", $offset, \PDO::PARAM_INT);
                }
            }

            $stmt->execute();

            $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            $rspt["status"] = "success";
            $rspt["msj"] = empty($rows) ? "Sin resultados" : "Consulta exitosa";
            $rspt["totalCount"] = count($rows);
            $rspt["data"] = $rows ?: [];
        } catch (\Exception $e) {
            $rspt["msj"] = $e->getMessage();
        }

        if (isset($isOwned)) {
            $this->releaseConnection($isOwned);
        }

        return $rspt;
    }
}
