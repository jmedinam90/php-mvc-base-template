<?php

class DtoGenerator
{
    public static function generate($config, $table)
    {
        echo "  -> Generando DTO..." . self::lineBreak();

        $columns = DatabaseReader::getColumns($table);

        if (empty($columns)) {
            echo "  [SKIP] Sin columnas: " . $table . self::lineBreak();
            return;
        }

        $project = $config["namespace"];
        $srcPath = $config["src_path"];

        $namespace = NameResolver::getDtoNamespace($project, $table);
        $className = NameResolver::getDtoClass($table);
        $filePath  = NameResolver::getDtoPath($srcPath, $table);

        $properties = self::buildProperties($columns);
        $methods    = self::buildMethods($columns);
        $toArray    = self::buildToArray($columns);

        $content = self::buildClass($namespace, $className, $properties, $methods, $toArray);

        FileWriter::createIfNotExists($filePath, $content);
    }

    private static function lineBreak()
    {
        return php_sapi_name() === 'cli' ? PHP_EOL : '<br>';
    }

    private static function buildProperties($columns)
    {
        $txt = "";

        foreach ($columns as $col) {
            $field = $col["Field"];
            $txt .= "    private $" . $field . ";\n";
        }

        return $txt . "\n";
    }

    private static function buildMethods($columns)
    {
        $txt = "";

        foreach ($columns as $col) {
            $field = $col["Field"];
            $method = ucfirst($field);

            $txt .= "    public function get{$method}()\n";
            $txt .= "    {\n";
            $txt .= "        return \$this->{$field};\n";
            $txt .= "    }\n\n";

            $txt .= "    public function set{$method}(\${$field})\n";
            $txt .= "    {\n";
            $txt .= "        \$this->{$field} = \${$field};\n";
            $txt .= "    }\n\n";
        }

        return $txt;
    }

    private static function buildToArray($columns)
    {
        $txt = "    public function toArray()\n";
        $txt .= "    {\n";
        $txt .= "        return [\n";

        foreach ($columns as $col) {
            $field = $col["Field"];
            $txt .= "            \"{$field}\" => \$this->{$field},\n";
        }

        $txt .= "        ];\n";
        $txt .= "    }\n";

        return $txt;
    }

    private static function buildClass($namespace, $className, $properties, $methods, $toArray)
    {
        $txt = "<?php\n\n";
        $txt .= "namespace {$namespace};\n\n";
        $txt .= "class {$className}\n";
        $txt .= "{\n";
        $txt .= $properties;
        $txt .= $methods;
        $txt .= $toArray;
        $txt .= "}\n";

        return $txt;
    }
}
