<?php

class ControllerGenerator
{
    public static function generate($config, $table)
    {
        echo "  -> Generando Controller..." . self::lineBreak();

        $columns = DatabaseReader::getColumns($table);

        if (empty($columns)) {
            echo "  [SKIP] Sin columnas: " . $table . self::lineBreak();
            return;
        }

        $project = $config["namespace"];
        $srcPath = $config["src_path"];

        $namespace  = NameResolver::getControllerNamespace($project, $table);
        $className  = NameResolver::getControllerClass($table);
        $daoClass   = NameResolver::getDaoClass($table);
        $dtoClass   = NameResolver::getDtoClass($table);
        $folderName = NameResolver::getFolderName($table);
        $filePath   = NameResolver::getControllerPath($srcPath, $table);
        $entityName = NameResolver::getEntityName($table);
        $dtoVar     = $folderName . "Dto";

        $content = self::buildClass(
            $project,
            $namespace,
            $className,
            $daoClass,
            $dtoClass,
            $folderName,
            $entityName,
            $columns,
            $dtoVar
        );

        FileWriter::createIfNotExists($filePath, $content);
    }

    private static function lineBreak()
    {
        return php_sapi_name() === 'cli' ? PHP_EOL : '<br>';
    }

    private static function buildClass($project, $namespace, $className, $daoClass, $dtoClass, $folderName, $entityName, $columns, $dtoVar)
    {
        $content = "<?php\n\n";
        $content .= "namespace " . $namespace . ";\n\n";
        $content .= "use " . $project . "\\models\\dao\\" . $folderName . "\\" . $daoClass . ";\n";
        $content .= "use " . $project . "\\models\\dto\\" . $folderName . "\\" . $dtoClass . ";\n\n";
        $content .= "use " . $project . "\\models\\dao\\select\\SelectDAO;\n";
        $content .= "use " . $project . "\\database\\DatabaseConnection;\n\n";
        $content .= "use " . $project . "\\helpers\\ControllerHelper;\n";
        $content .= "use " . $project . "\\helpers\\ValidationHelper;\n\n";

        $content .= "class " . $className . "\n";
        $content .= "{\n";
        $content .= "    public function __construct()\n";
        $content .= "    {\n";
        $content .= "    }\n\n";

        $content .= self::buildValidate($entityName, $columns, $dtoVar);
        $content .= self::buildHelper();
        $content .= self::buildInsert($entityName, $daoClass, $dtoVar, $columns);
        $content .= self::buildSelect($entityName, $daoClass, $dtoVar);
        $content .= self::buildUpdate($entityName, $daoClass, $dtoVar, $columns);

        $content .= "}\n";

        return $content;
    }

    private static function buildValidate($entityName, $columns, $dtoVar)
    {
        $method = "    public function validate" . $entityName . "($" . $dtoVar . ")\n";
        $method .= "    {\n";
        $method .= "        \$msj = \"\";\n\n";

        foreach ($columns as $column) {
            $field = $column["Field"];
            $methodName = ucfirst($field);
            $type = strtolower($column["Type"]);

            if ($field === "fechaRegistro" || $field === "fechaModificacion") {
                continue;
            }

            if (strpos($type, "date") !== false || strpos($type, "time") !== false || strpos($type, "timestamp") !== false) {
                $method .= "        if ($" . $dtoVar . "->get" . $methodName . "() !== null && trim((string) $" . $dtoVar . "->get" . $methodName . "()) !== \"\") {\n";
                $method .= "            $" . $dtoVar . "->set" . $methodName . "(trim((string) $" . $dtoVar . "->get" . $methodName . "()));\n";
                $method .= "            if (!ValidationHelper::isDateTime($" . $dtoVar . "->get" . $methodName . "())) {\n";
                $method .= "                \$msj .= \"El " . $field . " no es válido<br>\";\n";
                $method .= "            }\n";
                $method .= "        }\n\n";
            } elseif (strpos($type, "int") !== false || strpos($field, "id") === 0) {
                $method .= "        if ($" . $dtoVar . "->get" . $methodName . "() !== null && trim((string) $" . $dtoVar . "->get" . $methodName . "()) !== \"\") {\n";
                $method .= "            if (!ValidationHelper::isInt($" . $dtoVar . "->get" . $methodName . "()) || (int) $" . $dtoVar . "->get" . $methodName . "() <= 0) {\n";
                $method .= "                \$msj .= \"El " . $field . " no es válido<br>\";\n";
                $method .= "            } else {\n";
                $method .= "                $" . $dtoVar . "->set" . $methodName . "((int) $" . $dtoVar . "->get" . $methodName . "());\n";
                $method .= "            }\n";
                $method .= "        }\n\n";
            } elseif ($field === "activo") {
                $method .= "        if ($" . $dtoVar . "->getActivo() !== null && trim((string) $" . $dtoVar . "->getActivo()) !== \"\") {\n";
                $method .= "            $" . $dtoVar . "->setActivo(strtoupper(trim((string) $" . $dtoVar . "->getActivo())));\n";
                $method .= "            if ($" . $dtoVar . "->getActivo() !== \"S\" && $" . $dtoVar . "->getActivo() !== \"N\") {\n";
                $method .= "                \$msj .= \"El activo no es válido<br>\";\n";
                $method .= "            }\n";
                $method .= "        }\n\n";
            } else {
                $method .= "        \$" . $field . " = trim((string) $" . $dtoVar . "->get" . $methodName . "());\n";
                $method .= "        if (\$" . $field . " !== \"\") {\n";
                $method .= "            if (!ValidationHelper::isText(\$" . $field . ")) {\n";
                $method .= "                \$msj .= \"El " . $field . " no es válido<br>\";\n";
                $method .= "            } else {\n";
                $method .= "                $" . $dtoVar . "->set" . $methodName . "(\$" . $field . ");\n";
                $method .= "            }\n";
                $method .= "        }\n\n";
            }
        }

        $method .= "        if (\$msj !== \"\") {\n";
        $method .= "            return [\"status\" => \"error\", \"msj\" => \$msj];\n";
        $method .= "        }\n\n";
        $method .= "        return $" . $dtoVar . ";\n";
        $method .= "    }\n\n";

        return $method;
    }

    private static function buildHelper()
    {
        return "    private function dataToArray(\$data)\n" .
            "    {\n" .
            "        \$controllerHelper = new ControllerHelper();\n" .
            "        return \$controllerHelper->dataToArray(\$data);\n" .
            "    }\n\n";
    }

    private static function buildInsert($entityName, $daoClass, $dtoVar, $columns)
    {
        $method = "    public function insert" . $entityName . "($" . $dtoVar . ", \$connect = null)\n";
        $method .= "    {\n";
        $method .= "        $" . $dtoVar . " = \$this->validate" . $entityName . "($" . $dtoVar . ");\n";
        $method .= "        if (is_array($" . $dtoVar . ") && $" . $dtoVar . "[\"status\"] === \"error\") {\n";
        $method .= "            return [\"status\" => \"error\", \"msj\" => $" . $dtoVar . "[\"msj\"], \"data\" => null];\n";
        $method .= "        }\n\n";

        $method .= "        \$msj = \"\";\n";

        foreach ($columns as $index => $column) {
            $field = $column["Field"];
            $methodName = ucfirst($field);
            $type = strtolower($column["Type"]);
            $isNullable = strtoupper($column["Null"]) === "YES";

            if ($index === 0 || $field === "fechaRegistro" || $field === "fechaModificacion" || $field === "activo" || $isNullable) {
                continue;
            }

            if (strpos($type, "int") !== false || strpos($field, "id") === 0) {
                $method .= "\n";
                $method .= "        if ((string) $" . $dtoVar . "->get" . $methodName . "() === \"\" || (int) $" . $dtoVar . "->get" . $methodName . "() <= 0) {\n";
                $method .= "            \$msj .= \"El " . $field . " es requerido<br>\";\n";
                $method .= "        }\n";
            } else {
                $method .= "\n";
                $method .= "        if (trim((string) $" . $dtoVar . "->get" . $methodName . "()) === \"\") {\n";
                $method .= "            \$msj .= \"El " . $field . " es requerido<br>\";\n";
                $method .= "        }\n";
            }
        }

        $method .= "\n";
        $method .= "        if (\$msj !== \"\") {\n";
        $method .= "            return [\"status\" => \"error\", \"msj\" => \$msj, \"data\" => null];\n";
        $method .= "        }\n\n";

        $method .= "        $" . strtolower($entityName) . "Dao = new " . $daoClass . "();\n";
        $method .= "        $" . $dtoVar . " = $" . strtolower($entityName) . "Dao->insert" . $entityName . "($" . $dtoVar . ", \$connect);\n\n";

        $method .= "        if ($" . $dtoVar . " === \"\") {\n";
        $method .= "            return [\"status\" => \"error\", \"msj\" => \"No se pudo insertar\", \"data\" => null];\n";
        $method .= "        }\n\n";

        $method .= "        return [\"status\" => \"success\", \"msj\" => \"Insertado correctamente\", \"data\" => \$this->dataToArray($" . $dtoVar . ")];\n";
        $method .= "    }\n\n";

        return $method;
    }

    private static function buildSelect($entityName, $daoClass, $dtoVar)
    {
        $method = "    public function select" . $entityName . "($" . $dtoVar . ", \$connect = null, \$opts = [])\n";
        $method .= "    {\n";
        $method .= "        $" . $dtoVar . " = \$this->validate" . $entityName . "($" . $dtoVar . ");\n";
        $method .= "        if (is_array($" . $dtoVar . ") && $" . $dtoVar . "[\"status\"] === \"error\") {\n";
        $method .= "            return [\"status\" => \"error\", \"msj\" => $" . $dtoVar . "[\"msj\"], \"data\" => null];\n";
        $method .= "        }\n\n";

        $method .= "        $" . strtolower($entityName) . "Dao = new " . $daoClass . "();\n";
        $method .= "        $" . $dtoVar . " = $" . strtolower($entityName) . "Dao->select" . $entityName . "($" . $dtoVar . ", \$connect, \$opts);\n\n";

        $method .= "        if ($" . $dtoVar . " === \"\") {\n";
        $method .= "            return [\"status\" => \"error\", \"msj\" => \"No se encontraron registros\", \"data\" => null];\n";
        $method .= "        }\n\n";

        $method .= "        return [\"status\" => \"success\", \"msj\" => \"Consulta exitosa\", \"data\" => \$this->dataToArray($" . $dtoVar . "), \"totalCount\" => \\count($" . $dtoVar . ")];\n";
        $method .= "    }\n\n";

        return $method;
    }

    private static function buildUpdate($entityName, $daoClass, $dtoVar, $columns)
    {
        $pkField = $columns[0]["Field"];
        $pkMethod = ucfirst($pkField);

        $method = "    public function update" . $entityName . "($" . $dtoVar . ", \$connect = null)\n";
        $method .= "    {\n";
        $method .= "        $" . $dtoVar . " = \$this->validate" . $entityName . "($" . $dtoVar . ");\n";
        $method .= "        if (is_array($" . $dtoVar . ") && $" . $dtoVar . "[\"status\"] === \"error\") {\n";
        $method .= "            return [\"status\" => \"error\", \"msj\" => $" . $dtoVar . "[\"msj\"], \"data\" => null];\n";
        $method .= "        }\n\n";

        $method .= "        \$msj = \"\";\n\n";
        $method .= "        if ($" . $dtoVar . "->get" . $pkMethod . "() === null || (string) $" . $dtoVar . "->get" . $pkMethod . "() === \"\") {\n";
        $method .= "            \$msj .= \"El " . $pkField . " es requerido<br>\";\n";
        $method .= "        }\n";

        foreach ($columns as $index => $column) {
            $field = $column["Field"];
            $methodName = ucfirst($field);
            $type = strtolower($column["Type"]);
            $isNullable = strtoupper($column["Null"]) === "YES";

            if ($index === 0 || $field === "fechaRegistro" || $field === "fechaModificacion" || $field === "activo" || $isNullable) {
                continue;
            }

            if (strpos($type, "int") !== false || strpos($field, "id") === 0) {
                $method .= "\n";
                $method .= "        if ((string) $" . $dtoVar . "->get" . $methodName . "() === \"\" || (int) $" . $dtoVar . "->get" . $methodName . "() <= 0) {\n";
                $method .= "            \$msj .= \"El " . $field . " es requerido<br>\";\n";
                $method .= "        }\n";
            } else {
                $method .= "\n";
                $method .= "        if (trim((string) $" . $dtoVar . "->get" . $methodName . "()) === \"\") {\n";
                $method .= "            \$msj .= \"El " . $field . " es requerido<br>\";\n";
                $method .= "        }\n";
            }
        }

        $method .= "\n";
        $method .= "        if (\$msj !== \"\") {\n";
        $method .= "            return [\"status\" => \"error\", \"msj\" => \$msj, \"data\" => null];\n";
        $method .= "        }\n\n";

        $method .= "        $" . strtolower($entityName) . "Dao = new " . $daoClass . "();\n";
        $method .= "        $" . $dtoVar . " = $" . strtolower($entityName) . "Dao->update" . $entityName . "($" . $dtoVar . ", \$connect);\n\n";

        $method .= "        if ($" . $dtoVar . " === \"\") {\n";
        $method .= "            return [\"status\" => \"error\", \"msj\" => \"No se pudo actualizar\", \"data\" => null];\n";
        $method .= "        }\n\n";

        $method .= "        return [\"status\" => \"success\", \"msj\" => \"Actualizado correctamente\", \"data\" => \$this->dataToArray($" . $dtoVar . ")];\n";
        $method .= "    }\n";

        return $method;
    }
}
