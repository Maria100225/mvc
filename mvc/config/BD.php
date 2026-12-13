<?php
class BD extends PDO{
    private $host= "localhost";
    private $dbname= "mi_app";
    private $user= "root";
    private $pass= "";
    private int $registros;
    private array $bloqueos = [
        '/--/',
        '/#/',
        '/;/',
        // Palabras clave peligrosas
        '/\bUNION\b/i',
        '/\bDROP\b/i',
        '/\bTRUNCATE\b/i',
        '/\bALTER\b/i',
        // DELETE o UPDATE sin WHERE
        '/\bDELETE\b(?!.*WHERE)/i',
        '/\bUPDATE\b(?!.*WHERE)/i',
        // Funciones peligrosas
        '/\bLOAD_FILE\b/i',
        '/\bINTO OUTFILE\b/i'
    ];

    public function registrosAfectados(): int{
        return $this->registros;
    }

    public function __construct(){
        $stringConexion  = "mysql:host=$this->host;";
        $stringConexion .= "dbname=$this->dbname;";
        $stringConexion .= "charset=utf8mb4";
        parent::__construct($stringConexion, $this->user, $this->pass,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]
        );
        $this->registros = 0;
    }
 
    public function validar(string $query): bool {
        foreach ($this->bloqueos as $regex) {
            if (preg_match($regex, $query)) {
                return false;
            }
        }
        return true;
    }

    public function validarExcepcion(string $query): void {
        if (!$this->validar($query)) {
            throw new Exception('Excepcion ( validarExcepcion )');
        }
    }

    public function consulta(string $query, array $params = []) {
        $this->validarExcepcion($query);
            $this->registros = 0;
            $stmt = $this->prepare($query);
            $stmt->execute($params);
            $this->registros = $stmt->rowCount();
            return $stmt;
    }

    public function select(string $query, array $params = []): array {
        $result = $this->consulta($query, $params);
        $result->setFetchMode(PDO::FETCH_ASSOC);
        return $result->fetchAll();
    }

    public function insert(string $query, array $params = []): int {
        $this->consulta($query, $params);
        return $this->lastInsertId();
    }

    public function update(string $query, array $params = []): int {
        return $this->consulta($query, $params)->rowCount();
    }

    public function delete(string $query, array $params = []): int {
        return $this->consulta($query, $params)->rowCount();
    }

    public function __debugInfo() {
        return [];
    }

    public function __sleep() {
        return []; // evita serialización
    }     
}

?>