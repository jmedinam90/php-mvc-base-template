<?php

namespace app\logger;

class Logger
{
    private $path;
    private $name;

    public function __construct($name = 'app', $path = '')
    {
        // Ruta base de logs
        $this->path = $path === '' ? __DIR__ . '/../logs' : $path;
        
        // Crear carpeta si no existe
        if (!is_dir($this->path)) {
            mkdir($this->path, 0775, true);
        }

        // Nombre del archivo con fecha
        $this->name = date('Ymd') . '_' . $name . '.txt';
    }

    /**
     * Método base de escritura
     */
    private function write($message, $context = [], $level = null)
    {
        $file = rtrim($this->path, '/') . '/' . $this->name;

        $contextText = $context
            ? ' | ' . json_encode($context, JSON_UNESCAPED_UNICODE)
            : '';

        $levelText = $level ? " [{$level}]" : '';

        $line = date('Y-m-d H:i:s') . "{$levelText} --> {$message}{$contextText}" . PHP_EOL;

        file_put_contents($file, $line, FILE_APPEND);
    }

    /**
     * Log libre (sin nivel)
     */
    public function log($message, $context = [])
    {
        $this->write($message, $context);
    }

    /**
     * Nivel INFO
     */
    public function info($message, $context = [])
    {
        $this->write($message, $context, 'INFO');
    }

    /**
     * Nivel WARNING
     */
    public function warning($message, $context = [])
    {
        $this->write($message, $context, 'WARNING');
    }

    /**
     * Nivel ERROR
     */
    public function error($message, $context = [])
    {
        $this->write($message, $context, 'ERROR');
    }

    /**
     * Nivel Salto de linea
     */
    public function lineBreak($lines = 1)
    {
        $file = rtrim($this->path, '/') . '/' . $this->name;
        file_put_contents($file, str_repeat(PHP_EOL, $lines), FILE_APPEND);
    }
}
