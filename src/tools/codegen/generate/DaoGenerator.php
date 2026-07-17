<?php

class DaoGenerator
{
    public static function generate($config, $table)
    {
        echo "  -> Generando DAO..." . self::lineBreak();

        $columns = DatabaseReader::getColumns($table);

        if (empty($columns)) {
            echo "  [SKIP] Sin columnas: " . $table . self::lineBreak();
            return;
        }

        $project = $config["namespace"];
        $srcPath = $config["src_path"];

        $namespace  = NameResolver::getDaoNamespace($project, $table);
        $className  = NameResolver::getDaoClass($table);
        $dtoClass   = NameResolver::getDtoClass($table);
        $folderName = NameResolver::getFolderName($table);
        $filePath   = NameResolver::getDaoPath($srcPath, $table);
        $entityName = NameResolver::getEntityName($table);
        $dtoVar     = $folderName . "Dto";

        $content = self::buildClass(
            $project,
            $namespace,
            $className,
            $dtoClass,
            $folderName,
            $table,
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

    private static function buildClass($project, $namespace, $className, $dtoClass, $folderName, $table, $entityName, $columns, $dtoVar)
    {
        $content = "<?php\n\n";
        $content .= "namespace " . $namespace . ";\n\n";
        $content .= "use " . $project . "\\config\\database\\DatabaseConnection;\n";
        $content .= "use " . $project . "\\helpers\\DaoHelper;\n";
        $content .= "use " . $project . "\\models\\dto\\" . $folderName . "\\" . $dtoClass . ";\n\n";
        $content .= "class " . $className . "\n";
        $content .= "{\n";
        $content .= "    private \$cnx;\n";
        $content .= "    private \$db;\n\n";

        $content .= "    public function __construct()\n";
        $content .= "    {\n";
        $content .= "        \$this->db = new DatabaseConnection();\n";
        $content .= "    }\n\n";

        $content .= "    private function getConnection(\$connect = null)\n";
        $content .= "    {\n";
        $content .= "        if (\$connect !== null) {\n";
        $content .= "            return [\$connect, false];\n";
        $content .= "        }\n";
        $content .= "        return [\$this->db->connection(), true];\n";
        $content .= "    }\n\n";

        $content .= "    private function releaseConnection(\$isOwned)\n";
        $content .= "    {\n";
        $content .= "        if (\$isOwned) {\n";
        $content .= "            \$this->cnx = null;\n";
        $content .= "        }\n";
        $content .= "    }\n\n";

        $content .= self::buildInsert($table, $entityName, $dtoClass, $columns, $dtoVar);
        $content .= self::buildSelect($table, $entityName, $dtoClass, $columns, $dtoVar);
        $content .= self::buildUpdate($table, $entityName, $dtoClass, $columns, $dtoVar);

        $content .= "}\n";

        return $content;
    }

    private static function buildInsert($table, $entityName, $dtoClass, $columns, $dtoVar)
    {
        $pkField = $columns[0]["Field"];
        $insertFields = [];

        foreach ($columns as $column) {
            $field = $column["Field"];

            if ($field === $pkField || $field === "fechaRegistro" || $field === "fechaModificacion") {
                continue;
            }

            $insertFields[] = $field;
        }

        $method = "    public function insert" . $entityName . "($" . $dtoVar . ", \$connect = null)\n";
        $method .= "    {\n";
        $method .= "        \$tmp = \"\";\n";
        $method .= "        [\$this->cnx, \$isOwned] = \$this->getConnection(\$connect);\n\n";
        $method .= "        \$params = [];\n\n";

        foreach ($columns as $column) {
            $field = $column["Field"];

            if ($field === $pkField || $field === "fechaRegistro" || $field === "fechaModificacion") {
                continue;
            }

            $methodName = ucfirst($field);
            $pdoType = self::getPdoType($column["Type"]);

            $method .= "        if ($" . $dtoVar . "->get" . $methodName . "() !== null && $" . $dtoVar . "->get" . $methodName . "() !== \"\") {\n";
            $method .= "            \$params[\":" . $field . "\"] = [$" . $dtoVar . "->get" . $methodName . "(), " . $pdoType . "];\n";
            $method .= "        }\n\n";
        }

        $method .= "        \$query = \"INSERT INTO " . $table . " (" . implode(", ", $insertFields) . ") VALUES (:" . implode(", :", $insertFields) . ")\";\n";
        $method .= "        \$stmt = \$this->cnx->prepare(\$query);\n\n";

        $method .= "        foreach (\$params as \$k => \$v) {\n";
        $method .= "            \$stmt->bindValue(\$k, \$v[0], \$v[1]);\n";
        $method .= "        }\n\n";

        $method .= "        if (\$stmt->execute()) {\n";
        $method .= "            \$tmpDto = new " . $dtoClass . "();\n";
        $method .= "            \$tmpDto->set" . ucfirst($pkField) . "((int) \$this->cnx->lastInsertId());\n\n";
        $method .= "            \$tmp = \$this->select" . $entityName . "(\$tmpDto, \$this->cnx);\n";
        $method .= "        }\n\n";

        $method .= "        \$this->releaseConnection(\$isOwned);\n";
        $method .= "        return \$tmp;\n";
        $method .= "    }\n\n";

        return $method;
    }

    private static function buildSelect($table, $entityName, $dtoClass, $columns, $dtoVar)
    {
        $fields = [];

        foreach ($columns as $column) {
            $fields[] = $column["Field"];
        }

        $allowedFieldsTxt = '"' . implode('", "', $fields) . '"';

        $method = "    public function select" . $entityName . "($" . $dtoVar . ", \$connect = null, \$opts = [])\n";
        $method .= "    {\n";
        $method .= "        \$tmp = \"\";\n";
        $method .= "        [\$this->cnx, \$isOwned] = \$this->getConnection(\$connect);\n\n";
        $method .= "        \$where = [];\n";
        $method .= "        \$params = [];\n\n";

        foreach ($columns as $column) {
            $field = $column["Field"];
            $methodName = ucfirst($field);
            $pdoType = self::getPdoType($column["Type"]);

            $method .= "        if ($" . $dtoVar . "->get" . $methodName . "() !== null && $" . $dtoVar . "->get" . $methodName . "() !== \"\") {\n";
            $method .= "            \$where[] = \"" . $field . " = :" . $field . "\";\n";
            $method .= "            \$params[\":" . $field . "\"] = [$" . $dtoVar . "->get" . $methodName . "(), " . $pdoType . "];\n";
            $method .= "        }\n\n";
        }

        $method .= "        if (!empty(\$opts) && isset(\$opts[\"where\"]) && is_array(\$opts[\"where\"])) {\n";
        $method .= "            \$buildWhere = DaoHelper::buildWhereDateRange(\$opts[\"where\"]);\n\n";
        $method .= "            if (empty(\$buildWhere[\"where\"])) {\n";
        $method .= "                \$this->releaseConnection(\$isOwned);\n";
        $method .= "                return \$tmp;\n";
        $method .= "            }\n\n";
        $method .= "            \$where  = array_merge(\$where, \$buildWhere[\"where\"]);\n";
        $method .= "            \$params = array_merge(\$params, \$buildWhere[\"params\"]);\n";
        $method .= "        }\n\n";

        $method .= "        \$allowedFields = [" . $allowedFieldsTxt . "];\n";
        $method .= "        \$buildOrder = [\"sql\" => \"\"];\n\n";

        $method .= "        if (!empty(\$opts) && isset(\$opts[\"order\"]) && is_array(\$opts[\"order\"])) {\n";
        $method .= "            if (empty(\$opts[\"order\"][\"field\"])) {\n";
        $method .= "                \$this->releaseConnection(\$isOwned);\n";
        $method .= "                return \$tmp;\n";
        $method .= "            }\n\n";

        $method .= "            \$field = (string) \$opts[\"order\"][\"field\"];\n\n";
        $method .= "            if (!in_array(\$field, \$allowedFields, true)) {\n";
        $method .= "                \$this->releaseConnection(\$isOwned);\n";
        $method .= "                return \$tmp;\n";
        $method .= "            }\n\n";

        $method .= "            \$buildOrder = DaoHelper::buildOrderBy(\$opts[\"order\"]);\n";
        $method .= "        }\n\n";

        $method .= "        \$buildLimit = [\"sql\" => \"\"];\n\n";

        $method .= "        if (!empty(\$opts) && isset(\$opts[\"pagination\"]) && is_array(\$opts[\"pagination\"])) {\n";
        $method .= "            if (!isset(\$opts[\"pagination\"][\"limit\"])) {\n";
        $method .= "                \$this->releaseConnection(\$isOwned);\n";
        $method .= "                return \$tmp;\n";
        $method .= "            }\n\n";

        $method .= "            \$buildLimit = DaoHelper::buildLimitOffset(\$opts[\"pagination\"]);\n\n";
        $method .= "            if (\$buildLimit[\"sql\"] === \"\") {\n";
        $method .= "                \$this->releaseConnection(\$isOwned);\n";
        $method .= "                return \$tmp;\n";
        $method .= "            }\n";
        $method .= "        }\n\n";

        $method .= "        \$query = \"SELECT " . implode(", ", $fields) . " FROM " . $table . "\";\n\n";
        $method .= "        if (!empty(\$where)) {\n";
        $method .= "            \$query .= \" WHERE \" . implode(\" AND \", \$where);\n";
        $method .= "        }\n\n";

        $method .= "        \$query .= \$buildOrder[\"sql\"] . \$buildLimit[\"sql\"];\n";
        $method .= "        \$stmt = \$this->cnx->prepare(\$query);\n\n";

        $method .= "        foreach (\$params as \$k => \$v) {\n";
        $method .= "            \$stmt->bindValue(\$k, \$v[0], \$v[1]);\n";
        $method .= "        }\n\n";

        $method .= "        if (\$stmt->execute()) {\n";
        $method .= "            \$rows = \$stmt->fetchAll(\\PDO::FETCH_ASSOC);\n\n";
        $method .= "            \$data = [];\n";
        $method .= "            foreach (\$rows as \$i => \$row) {\n";
        $method .= "                \$r = new " . $dtoClass . "();\n";

        foreach ($fields as $field) {
            $methodName = ucfirst($field);
            $method .= "                \$r->set" . $methodName . "(\$row[\"" . $field . "\"]);\n";
        }

        $method .= "                \$data[\$i] = \$r;\n";
        $method .= "            }\n\n";

        $method .= "            if (!empty(\$data)) {\n";
        $method .= "                \$tmp = \$data;\n";
        $method .= "            }\n";
        $method .= "        }\n\n";

        $method .= "        \$this->releaseConnection(\$isOwned);\n";
        $method .= "        return \$tmp;\n";
        $method .= "    }\n\n";

        return $method;
    }

    private static function buildUpdate($table, $entityName, $dtoClass, $columns, $dtoVar)
    {
        $pkField = $columns[0]["Field"];

        $method = "    public function update" . $entityName . "($" . $dtoVar . ", \$connect = null)\n";
        $method .= "    {\n";
        $method .= "        \$tmp = \"\";\n";
        $method .= "        [\$this->cnx, \$isOwned] = \$this->getConnection(\$connect);\n\n";
        $method .= "        \$set = [];\n";
        $method .= "        \$params = [];\n\n";

        $methodNamePk = ucfirst($pkField);
        $method .= "        if ($" . $dtoVar . "->get" . $methodNamePk . "() !== null && $" . $dtoVar . "->get" . $methodNamePk . "() !== \"\") {\n";
        $method .= "            \$params[\":" . $pkField . "\"] = [$" . $dtoVar . "->get" . $methodNamePk . "(), \\PDO::PARAM_INT];\n";
        $method .= "        }\n\n";

        foreach ($columns as $column) {
            $field = $column["Field"];

            if ($field === $pkField || $field === "fechaRegistro" || $field === "fechaModificacion") {
                continue;
            }

            $methodName = ucfirst($field);
            $pdoType = self::getPdoType($column["Type"]);

            $method .= "        if ($" . $dtoVar . "->get" . $methodName . "() !== null && $" . $dtoVar . "->get" . $methodName . "() !== \"\") {\n";
            $method .= "            \$set[] = \"" . $field . " = :" . $field . "\";\n";
            $method .= "            \$params[\":" . $field . "\"] = [$" . $dtoVar . "->get" . $methodName . "(), " . $pdoType . "];\n";
            $method .= "        }\n\n";
        }

        $method .= "        if (empty(\$set)) {\n";
        $method .= "            \$this->releaseConnection(\$isOwned);\n";
        $method .= "            return \$tmp;\n";
        $method .= "        }\n\n";

        $method .= "        \$query = \"UPDATE " . $table . " SET \" . implode(\", \", \$set) . \" WHERE " . $pkField . " = :" . $pkField . "\";\n";
        $method .= "        \$stmt = \$this->cnx->prepare(\$query);\n\n";

        $method .= "        foreach (\$params as \$k => \$v) {\n";
        $method .= "            \$stmt->bindValue(\$k, \$v[0], \$v[1]);\n";
        $method .= "        }\n\n";

        $method .= "        if (\$stmt->execute()) {\n";
        $method .= "            \$tmpDto = new " . $dtoClass . "();\n";
        $method .= "            \$tmpDto->set" . $methodNamePk . "((int) $" . $dtoVar . "->get" . $methodNamePk . "());\n\n";
        $method .= "            \$tmp = \$this->select" . $entityName . "(\$tmpDto, \$this->cnx);\n";
        $method .= "        }\n\n";

        $method .= "        \$this->releaseConnection(\$isOwned);\n";
        $method .= "        return \$tmp;\n";
        $method .= "    }\n";

        return $method;
    }

    private static function getPdoType($type)
    {
        $type = strtolower($type);

        if (strpos($type, "int") !== false) {
            return "\\PDO::PARAM_INT";
        }

        return "\\PDO::PARAM_STR";
    }
}
