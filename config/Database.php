<?php

class Database
{
    private static ?Database $instance = null;
    private mysqli $connection;

    private function __construct()
    {
        // Detecta automaticamente Docker (env vars definidas) ou XAMPP (usa root sem senha)
        $host    = getenv('DB_HOST') ?: 'localhost';
        $banco   = getenv('DB_NAME') ?: 'empresa_db';
        $usuario = getenv('DB_USER') ?: 'root';   // XAMPP: root sem senha por padrão
        $senha   = getenv('DB_PASS') ?: '';        // XAMPP: vazio; Docker: lê do env

        $mysqli = new mysqli($host, $usuario, $senha, $banco);

        if ($mysqli->connect_error) {
            die("Erro de conexão com o banco de dados: " . $mysqli->connect_error);
        }

        $mysqli->set_charset("utf8mb4");
        $this->connection = $mysqli;
    }

    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function getConnection(): mysqli
    {
        return $this->connection;
    }
}
