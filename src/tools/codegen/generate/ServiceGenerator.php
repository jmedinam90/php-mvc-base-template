<?php

class ServiceGenerator
{
    public static function generate($config, $table)
    {
        echo "  -> Generando Service..." . self::lineBreak();

        $columns = DatabaseReader::getColumns($table);

        if (empty($columns)) {
            echo "  [SKIP] Sin columnas: " . $table . self::lineBreak();
            return;
        }

        $project = $config["namespace"];
        $srcPath = $config["src_path"];

        $className = NameResolver::getServiceClass($table);
        $controllerClass = NameResolver::getControllerClass($table);
        $dtoClass = NameResolver::getDtoClass($table);
        $folderName = NameResolver::getFolderName($table);
        $filePath = NameResolver::getServicePath($srcPath, $table);
        $entityName = NameResolver::getEntityName($table);

        $serviceVar = lcfirst($entityName) . "Service";
        $dtoVar = $folderName . "Dto";

        $content = self::buildClass(
            $project,
            $className,
            $controllerClass,
            $dtoClass,
            $folderName,
            $entityName,
            $columns,
            $serviceVar,
            $dtoVar
        );

        FileWriter::createIfNotExists($filePath, $content);
    }

    private static function buildClass($project, $className, $controllerClass, $dtoClass, $folderName, $entityName, $columns, $serviceVar, $dtoVar)
    {
        $content = "<?php\n\n";
        $content .= "require_once __DIR__ . '/../../../autoload.php';\n";
        $content .= "require_once __DIR__ . '/../../helpers/ServiceGuard.php';\n\n";

        $content .= "use " . $project . "\\controllers\\" . $folderName . "\\" . $controllerClass . ";\n";
        $content .= "use " . $project . "\\models\\dto\\" . $folderName . "\\" . $dtoClass . ";\n\n";

        $content .= "class " . $className . "\n";
        $content .= "{\n";
        $content .= "    public function __construct() {}\n\n";

        $content .= self::buildMethod("insert", $entityName, $controllerClass, $dtoVar, false);
        $content .= self::buildMethod("select", $entityName, $controllerClass, $dtoVar, true);
        $content .= self::buildMethod("update", $entityName, $controllerClass, $dtoVar, false);

        $content .= "}\n\n";

        $content .= self::buildPostVars($columns);
        $content .= "\$accion = \$_POST[\"accion\"] ?? null;\n\n";
        $content .= "\$" . $serviceVar . " = new " . $className . "();\n";
        $content .= "\$" . $dtoVar . " = new " . $dtoClass . "();\n\n";
        $content .= self::buildDtoSetters($columns, $dtoVar);
        $content .= self::buildOpts($entityName);
        $content .= self::buildSwitch($entityName, $serviceVar, $dtoVar);

        return $content;
    }

    private static function buildMethod($action, $entityName, $controllerClass, $dtoVar, $useOpts = false)
    {
        $controllerVar = lcfirst($controllerClass);

        if ($useOpts) {
            $method = "    public function " . $action . $entityName . "($" . $dtoVar . ", \$opts = [])\n";
            $method .= "    {\n";
            $method .= "        \$" . $controllerVar . " = new " . $controllerClass . "();\n";
            $method .= "        return json_encode(\$" . $controllerVar . "->" . $action . $entityName . "($" . $dtoVar . ", null, \$opts));\n";
            $method .= "    }\n\n";
        } else {
            $method = "    public function " . $action . $entityName . "($" . $dtoVar . ")\n";
            $method .= "    {\n";
            $method .= "        \$" . $controllerVar . " = new " . $controllerClass . "();\n";
            $method .= "        return json_encode(\$" . $controllerVar . "->" . $action . $entityName . "($" . $dtoVar . "));\n";
            $method .= "    }\n\n";
        }

        return $method;
    }

    private static function buildPostVars($columns)
    {
        $content = "";

        foreach ($columns as $column) {
            $field = $column["Field"];
            $content .= "\$" . $field . " = \$_POST[\"" . $field . "\"] ?? null;\n";
        }

        $content .= "\n";

        return $content;
    }

    private static function buildDtoSetters($columns, $dtoVar)
    {
        $content = "";

        foreach ($columns as $column) {
            $field = $column["Field"];
            $methodName = ucfirst($field);

            $content .= "\$" . $dtoVar . "->set" . $methodName . "($" . $field . ");\n";
        }

        $content .= "\n";

        return $content;
    }

    private static function buildOpts($entityName)
    {
        $content = "\$from = \$_POST[\"from\"] ?? null;\n";
        $content .= "\$to = \$_POST[\"to\"] ?? null;\n";
        $content .= "\$field = \$_POST[\"field\"] ?? null;\n";
        $content .= "\$type = \$_POST[\"type\"] ?? null;\n";
        $content .= "\$limit = \$_POST[\"limit\"] ?? null;\n";
        $content .= "\$offset = \$_POST[\"offset\"] ?? null;\n\n";

        $content .= "\$opts = [];\n";
        $content .= "if (\$accion === \"select" . $entityName . "\") {\n";
        $content .= "    if (\$from !== null && \$to !== null) {\n";
        $content .= "        \$opts[\"where\"][\"from\"] = \$from;\n";
        $content .= "        \$opts[\"where\"][\"to\"] = \$to;\n";
        $content .= "    }\n\n";

        $content .= "    if (\$field !== null) {\n";
        $content .= "        \$opts[\"order\"][\"field\"] = \$field;\n";
        $content .= "        \$opts[\"order\"][\"type\"] = \$type ?? \"ASC\";\n";
        $content .= "    }\n\n";

        $content .= "    if (\$limit !== null && \$offset !== null) {\n";
        $content .= "        \$opts[\"pagination\"][\"limit\"] = \$limit;\n";
        $content .= "        \$opts[\"pagination\"][\"offset\"] = \$offset;\n";
        $content .= "    }\n";
        $content .= "}\n\n";

        return $content;
    }

    private static function buildSwitch($entityName, $serviceVar, $dtoVar)
    {
        $content = "switch (\$accion) {\n";

        $content .= "    case 'insert" . $entityName . "':\n";
        $content .= "        echo \$" . $serviceVar . "->insert" . $entityName . "($" . $dtoVar . ");\n";
        $content .= "        break;\n\n";

        $content .= "    case 'select" . $entityName . "':\n";
        $content .= "        echo \$" . $serviceVar . "->select" . $entityName . "($" . $dtoVar . ", \$opts);\n";
        $content .= "        break;\n\n";

        $content .= "    case 'update" . $entityName . "':\n";
        $content .= "        echo \$" . $serviceVar . "->update" . $entityName . "($" . $dtoVar . ");\n";
        $content .= "        break;\n\n";

        $content .= "    default:\n";
        $content .= "        echo '{\"status\":\"error\", \"msj\": \"Petición No Definida\", \"data\":\"null\"}';\n";
        $content .= "        break;\n";
        $content .= "}\n";

        return $content;
    }

    private static function lineBreak()
    {
        return php_sapi_name() === "cli" ? PHP_EOL : "<br>";
    }
}
