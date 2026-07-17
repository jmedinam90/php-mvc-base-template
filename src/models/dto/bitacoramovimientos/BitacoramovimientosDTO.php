<?php

namespace app\models\dto\bitacoramovimientos;

class BitacoramovimientosDTO
{
    private $idBitacoraMovimiento;
    private $cveAccion;
    private $txtAccion;
    private $estatus;
    private $idUsuario;
    private $ipOrigen;
    private $tipo;
    private $observaciones;
    private $activo;
    private $fechaRegistro;

    public function getIdBitacoraMovimiento()
    {
        return $this->idBitacoraMovimiento;
    }

    public function setIdBitacoraMovimiento($idBitacoraMovimiento)
    {
        $this->idBitacoraMovimiento = $idBitacoraMovimiento;
    }

    public function getCveAccion()
    {
        return $this->cveAccion;
    }

    public function setCveAccion($cveAccion)
    {
        $this->cveAccion = $cveAccion;
    }

    public function getTxtAccion()
    {
        return $this->txtAccion;
    }

    public function setTxtAccion($txtAccion)
    {
        $this->txtAccion = $txtAccion;
    }

    public function getEstatus()
    {
        return $this->estatus;
    }

    public function setEstatus($estatus)
    {
        $this->estatus = $estatus;
    }

    public function getIdUsuario()
    {
        return $this->idUsuario;
    }

    public function setIdUsuario($idUsuario)
    {
        $this->idUsuario = $idUsuario;
    }

    public function getIpOrigen()
    {
        return $this->ipOrigen;
    }

    public function setIpOrigen($ipOrigen)
    {
        $this->ipOrigen = $ipOrigen;
    }

    public function getTipo()
    {
        return $this->tipo;
    }

    public function setTipo($tipo)
    {
        $this->tipo = $tipo;
    }

    public function getObservaciones()
    {
        return $this->observaciones;
    }

    public function setObservaciones($observaciones)
    {
        $this->observaciones = $observaciones;
    }

    public function getActivo()
    {
        return $this->activo;
    }

    public function setActivo($activo)
    {
        $this->activo = $activo;
    }

    public function getFechaRegistro()
    {
        return $this->fechaRegistro;
    }

    public function setFechaRegistro($fechaRegistro)
    {
        $this->fechaRegistro = $fechaRegistro;
    }

    public function toArray()
    {
        return [
            "idBitacoraMovimiento" => $this->idBitacoraMovimiento,
            "cveAccion" => $this->cveAccion,
            "txtAccion" => $this->txtAccion,
            "estatus" => $this->estatus,
            "idUsuario" => $this->idUsuario,
            "ipOrigen" => $this->ipOrigen,
            "tipo" => $this->tipo,
            "observaciones" => $this->observaciones,
            "activo" => $this->activo,
            "fechaRegistro" => $this->fechaRegistro,
        ];
    }
}
