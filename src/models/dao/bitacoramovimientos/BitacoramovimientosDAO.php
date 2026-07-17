<?php

namespace app\models\dao\bitacoramovimientos;

use app\config\database\DatabaseConnection;
use app\helpers\DaoHelper;
use app\models\dto\bitacoramovimientos\BitacoramovimientosDTO;

class BitacoramovimientosDAO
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
            return [$connect, false];
        }
        return [$this->db->connection(), true];
    }

    private function releaseConnection($isOwned)
    {
        if ($isOwned) {
            $this->cnx = null;
        }
    }

    public function insertBitacoramovimientos($bitacoramovimientosDto, $connect = null)
    {
        $tmp = "";
        [$this->cnx, $isOwned] = $this->getConnection($connect);

        $params = [];

        if ($bitacoramovimientosDto->getCveAccion() !== null && $bitacoramovimientosDto->getCveAccion() !== "") {
            $params[":cveAccion"] = [$bitacoramovimientosDto->getCveAccion(), \PDO::PARAM_INT];
        }

        if ($bitacoramovimientosDto->getTxtAccion() !== null && $bitacoramovimientosDto->getTxtAccion() !== "") {
            $params[":txtAccion"] = [$bitacoramovimientosDto->getTxtAccion(), \PDO::PARAM_STR];
        }

        if ($bitacoramovimientosDto->getEstatus() !== null && $bitacoramovimientosDto->getEstatus() !== "") {
            $params[":estatus"] = [$bitacoramovimientosDto->getEstatus(), \PDO::PARAM_STR];
        }

        if ($bitacoramovimientosDto->getIdUsuario() !== null && $bitacoramovimientosDto->getIdUsuario() !== "") {
            $params[":idUsuario"] = [$bitacoramovimientosDto->getIdUsuario(), \PDO::PARAM_INT];
        }

        if ($bitacoramovimientosDto->getIpOrigen() !== null && $bitacoramovimientosDto->getIpOrigen() !== "") {
            $params[":ipOrigen"] = [$bitacoramovimientosDto->getIpOrigen(), \PDO::PARAM_STR];
        }

        if ($bitacoramovimientosDto->getTipo() !== null && $bitacoramovimientosDto->getTipo() !== "") {
            $params[":tipo"] = [$bitacoramovimientosDto->getTipo(), \PDO::PARAM_STR];
        }

        if ($bitacoramovimientosDto->getObservaciones() !== null && $bitacoramovimientosDto->getObservaciones() !== "") {
            $params[":observaciones"] = [$bitacoramovimientosDto->getObservaciones(), \PDO::PARAM_STR];
        }

        if ($bitacoramovimientosDto->getActivo() !== null && $bitacoramovimientosDto->getActivo() !== "") {
            $params[":activo"] = [$bitacoramovimientosDto->getActivo(), \PDO::PARAM_STR];
        }

        $query = "INSERT INTO bitacora_movimientos (cveAccion, txtAccion, estatus, idUsuario, ipOrigen, tipo, observaciones, activo) VALUES (:cveAccion, :txtAccion, :estatus, :idUsuario, :ipOrigen, :tipo, :observaciones, :activo)";
        $stmt = $this->cnx->prepare($query);

        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v[0], $v[1]);
        }

        if ($stmt->execute()) {
            $tmpDto = new BitacoramovimientosDTO();
            $tmpDto->setIdBitacoraMovimiento((int) $this->cnx->lastInsertId());

            $tmp = $this->selectBitacoramovimientos($tmpDto, $this->cnx);
        }

        $this->releaseConnection($isOwned);
        return $tmp;
    }

    public function selectBitacoramovimientos($bitacoramovimientosDto, $connect = null, $opts = [])
    {
        $tmp = "";
        [$this->cnx, $isOwned] = $this->getConnection($connect);

        $where = [];
        $params = [];

        if ($bitacoramovimientosDto->getIdBitacoraMovimiento() !== null && $bitacoramovimientosDto->getIdBitacoraMovimiento() !== "") {
            $where[] = "idBitacoraMovimiento = :idBitacoraMovimiento";
            $params[":idBitacoraMovimiento"] = [$bitacoramovimientosDto->getIdBitacoraMovimiento(), \PDO::PARAM_INT];
        }

        if ($bitacoramovimientosDto->getCveAccion() !== null && $bitacoramovimientosDto->getCveAccion() !== "") {
            $where[] = "cveAccion = :cveAccion";
            $params[":cveAccion"] = [$bitacoramovimientosDto->getCveAccion(), \PDO::PARAM_INT];
        }

        if ($bitacoramovimientosDto->getTxtAccion() !== null && $bitacoramovimientosDto->getTxtAccion() !== "") {
            $where[] = "txtAccion = :txtAccion";
            $params[":txtAccion"] = [$bitacoramovimientosDto->getTxtAccion(), \PDO::PARAM_STR];
        }

        if ($bitacoramovimientosDto->getEstatus() !== null && $bitacoramovimientosDto->getEstatus() !== "") {
            $where[] = "estatus = :estatus";
            $params[":estatus"] = [$bitacoramovimientosDto->getEstatus(), \PDO::PARAM_STR];
        }

        if ($bitacoramovimientosDto->getIdUsuario() !== null && $bitacoramovimientosDto->getIdUsuario() !== "") {
            $where[] = "idUsuario = :idUsuario";
            $params[":idUsuario"] = [$bitacoramovimientosDto->getIdUsuario(), \PDO::PARAM_INT];
        }

        if ($bitacoramovimientosDto->getIpOrigen() !== null && $bitacoramovimientosDto->getIpOrigen() !== "") {
            $where[] = "ipOrigen = :ipOrigen";
            $params[":ipOrigen"] = [$bitacoramovimientosDto->getIpOrigen(), \PDO::PARAM_STR];
        }

        if ($bitacoramovimientosDto->getTipo() !== null && $bitacoramovimientosDto->getTipo() !== "") {
            $where[] = "tipo = :tipo";
            $params[":tipo"] = [$bitacoramovimientosDto->getTipo(), \PDO::PARAM_STR];
        }

        if ($bitacoramovimientosDto->getObservaciones() !== null && $bitacoramovimientosDto->getObservaciones() !== "") {
            $where[] = "observaciones = :observaciones";
            $params[":observaciones"] = [$bitacoramovimientosDto->getObservaciones(), \PDO::PARAM_STR];
        }

        if ($bitacoramovimientosDto->getActivo() !== null && $bitacoramovimientosDto->getActivo() !== "") {
            $where[] = "activo = :activo";
            $params[":activo"] = [$bitacoramovimientosDto->getActivo(), \PDO::PARAM_STR];
        }

        if ($bitacoramovimientosDto->getFechaRegistro() !== null && $bitacoramovimientosDto->getFechaRegistro() !== "") {
            $where[] = "fechaRegistro = :fechaRegistro";
            $params[":fechaRegistro"] = [$bitacoramovimientosDto->getFechaRegistro(), \PDO::PARAM_STR];
        }

        if (!empty($opts) && isset($opts["where"]) && is_array($opts["where"])) {
            $buildWhere = DaoHelper::buildWhereDateRange($opts["where"]);

            if (empty($buildWhere["where"])) {
                $this->releaseConnection($isOwned);
                return $tmp;
            }

            $where  = array_merge($where, $buildWhere["where"]);
            $params = array_merge($params, $buildWhere["params"]);
        }

        $allowedFields = ["idBitacoraMovimiento", "cveAccion", "txtAccion", "estatus", "idUsuario", "ipOrigen", "tipo", "observaciones", "activo", "fechaRegistro"];
        $buildOrder = ["sql" => ""];

        if (!empty($opts) && isset($opts["order"]) && is_array($opts["order"])) {
            if (empty($opts["order"]["field"])) {
                $this->releaseConnection($isOwned);
                return $tmp;
            }

            $field = (string) $opts["order"]["field"];

            if (!in_array($field, $allowedFields, true)) {
                $this->releaseConnection($isOwned);
                return $tmp;
            }

            $buildOrder = DaoHelper::buildOrderBy($opts["order"]);
        }

        $buildLimit = ["sql" => ""];

        if (!empty($opts) && isset($opts["pagination"]) && is_array($opts["pagination"])) {
            if (!isset($opts["pagination"]["limit"])) {
                $this->releaseConnection($isOwned);
                return $tmp;
            }

            $buildLimit = DaoHelper::buildLimitOffset($opts["pagination"]);

            if ($buildLimit["sql"] === "") {
                $this->releaseConnection($isOwned);
                return $tmp;
            }
        }

        $query = "SELECT idBitacoraMovimiento, cveAccion, txtAccion, estatus, idUsuario, ipOrigen, tipo, observaciones, activo, fechaRegistro FROM bitacora_movimientos";

        if (!empty($where)) {
            $query .= " WHERE " . implode(" AND ", $where);
        }

        $query .= $buildOrder["sql"] . $buildLimit["sql"];
        $stmt = $this->cnx->prepare($query);

        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v[0], $v[1]);
        }

        if ($stmt->execute()) {
            $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            $data = [];
            foreach ($rows as $i => $row) {
                $r = new BitacoramovimientosDTO();
                $r->setIdBitacoraMovimiento($row["idBitacoraMovimiento"]);
                $r->setCveAccion($row["cveAccion"]);
                $r->setTxtAccion($row["txtAccion"]);
                $r->setEstatus($row["estatus"]);
                $r->setIdUsuario($row["idUsuario"]);
                $r->setIpOrigen($row["ipOrigen"]);
                $r->setTipo($row["tipo"]);
                $r->setObservaciones($row["observaciones"]);
                $r->setActivo($row["activo"]);
                $r->setFechaRegistro($row["fechaRegistro"]);
                $data[$i] = $r;
            }

            if (!empty($data)) {
                $tmp = $data;
            }
        }

        $this->releaseConnection($isOwned);
        return $tmp;
    }

    public function updateBitacoramovimientos($bitacoramovimientosDto, $connect = null)
    {
        $tmp = "";
        [$this->cnx, $isOwned] = $this->getConnection($connect);

        $set = [];
        $params = [];

        if ($bitacoramovimientosDto->getIdBitacoraMovimiento() !== null && $bitacoramovimientosDto->getIdBitacoraMovimiento() !== "") {
            $params[":idBitacoraMovimiento"] = [$bitacoramovimientosDto->getIdBitacoraMovimiento(), \PDO::PARAM_INT];
        }

        if ($bitacoramovimientosDto->getCveAccion() !== null && $bitacoramovimientosDto->getCveAccion() !== "") {
            $set[] = "cveAccion = :cveAccion";
            $params[":cveAccion"] = [$bitacoramovimientosDto->getCveAccion(), \PDO::PARAM_INT];
        }

        if ($bitacoramovimientosDto->getTxtAccion() !== null && $bitacoramovimientosDto->getTxtAccion() !== "") {
            $set[] = "txtAccion = :txtAccion";
            $params[":txtAccion"] = [$bitacoramovimientosDto->getTxtAccion(), \PDO::PARAM_STR];
        }

        if ($bitacoramovimientosDto->getEstatus() !== null && $bitacoramovimientosDto->getEstatus() !== "") {
            $set[] = "estatus = :estatus";
            $params[":estatus"] = [$bitacoramovimientosDto->getEstatus(), \PDO::PARAM_STR];
        }

        if ($bitacoramovimientosDto->getIdUsuario() !== null && $bitacoramovimientosDto->getIdUsuario() !== "") {
            $set[] = "idUsuario = :idUsuario";
            $params[":idUsuario"] = [$bitacoramovimientosDto->getIdUsuario(), \PDO::PARAM_INT];
        }

        if ($bitacoramovimientosDto->getIpOrigen() !== null && $bitacoramovimientosDto->getIpOrigen() !== "") {
            $set[] = "ipOrigen = :ipOrigen";
            $params[":ipOrigen"] = [$bitacoramovimientosDto->getIpOrigen(), \PDO::PARAM_STR];
        }

        if ($bitacoramovimientosDto->getTipo() !== null && $bitacoramovimientosDto->getTipo() !== "") {
            $set[] = "tipo = :tipo";
            $params[":tipo"] = [$bitacoramovimientosDto->getTipo(), \PDO::PARAM_STR];
        }

        if ($bitacoramovimientosDto->getObservaciones() !== null && $bitacoramovimientosDto->getObservaciones() !== "") {
            $set[] = "observaciones = :observaciones";
            $params[":observaciones"] = [$bitacoramovimientosDto->getObservaciones(), \PDO::PARAM_STR];
        }

        if ($bitacoramovimientosDto->getActivo() !== null && $bitacoramovimientosDto->getActivo() !== "") {
            $set[] = "activo = :activo";
            $params[":activo"] = [$bitacoramovimientosDto->getActivo(), \PDO::PARAM_STR];
        }

        if (empty($set)) {
            $this->releaseConnection($isOwned);
            return $tmp;
        }

        $query = "UPDATE bitacora_movimientos SET " . implode(", ", $set) . " WHERE idBitacoraMovimiento = :idBitacoraMovimiento";
        $stmt = $this->cnx->prepare($query);

        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v[0], $v[1]);
        }

        if ($stmt->execute()) {
            $tmpDto = new BitacoramovimientosDTO();
            $tmpDto->setIdBitacoraMovimiento((int) $bitacoramovimientosDto->getIdBitacoraMovimiento());

            $tmp = $this->selectBitacoramovimientos($tmpDto, $this->cnx);
        }

        $this->releaseConnection($isOwned);
        return $tmp;
    }
}
