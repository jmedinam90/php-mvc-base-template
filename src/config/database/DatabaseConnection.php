<?php

namespace app\config\database;

class DatabaseConnection
{
    private $host;
    private $port;
    private $dbname;
    private $charset;
    private $user;
    private $pass;

    public function __construct()
    {
        $this->host    = getenv('DB_HOST');
        $this->port    = getenv('DB_PORT');
        $this->dbname  = getenv('DB_NAME');
        $this->user    = getenv('DB_USER');
        $this->pass    = getenv('DB_PASSWORD');
        $this->charset = getenv('DB_CHARSET') ?: 'utf8mb4';
    }

    public function connection()
    {
        if (empty($this->host) || empty($this->port) || empty($this->dbname) || empty($this->user) || empty($this->pass)) {
            throw new \Exception('Faltan variables de entorno de base de datos (.env).');
        }

        $dsn = "mysql:host={$this->host};port={$this->port};dbname={$this->dbname};charset={$this->charset}";

        $options = [
            \PDO::ATTR_ERRMODE            => \PDO::ERRMODE_SILENT,
            \PDO::ATTR_DEFAULT_FETCH_MODE => \PDO::FETCH_ASSOC,
            \PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            return new \PDO($dsn, $this->user, $this->pass, $options);
        } catch (\PDOException $e) {
            throw new \Exception('No se pudo conectar a la base de datos.', 0, $e);
        }
    }
}
