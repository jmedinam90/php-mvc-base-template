<?php

namespace app\helpers;

use app\helpers\UtilityHelper;

class ControllerHelper
{
    public function __construct() {}

    public function dataToArray($data)
    {
        if (empty($data) || !is_array($data)) {
            return [];
        }

        for ($i = 0; $i < count($data); $i++) {
            $data[$i] = $data[$i]->toArray();

            if (isset($data[$i]["fechaRegistro"])) {
                $data[$i]["fechaRegistro"] = UtilityHelper::formatDateTime($data[$i]["fechaRegistro"]);
            }

            if (isset($data[$i]["fechaModificacion"]) && $data[$i]["fechaModificacion"] !== null) {
                $data[$i]["fechaModificacion"] = UtilityHelper::formatDateTime($data[$i]["fechaModificacion"]);
            }
        }

        return $data;
    }
}
