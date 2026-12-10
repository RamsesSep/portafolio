<?php 
class Modelo {
    /** 
     * @var string $rutaBD
     */
    private $rutaBD;

    public function __construct()
    {
        $this->rutaBD  = __DIR__ . '/../bd/base.db';
    }
    
    public function prueba()
    {
        try {
            /** @var PDO */
            $pdo = new PDO('sqlite:' . $this->rutaBD);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

            $pdo->exec("
                CREATE TABLE IF NOT EXISTS prueba (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    nombre TEXT NOT NULL
                )
            ");

            $stmt = $pdo->prepare('INSERT INTO prueba (nombre) VALUES (:nombre)');
            $stmt->execute(array(':nombre' => 'Registro de prueba SQLite'));

            if ($stmt) {
                echo "Conexión y escritura correcta en SQLite";
            }

        } catch (PDOException $e) {
            echo 'Error SQLite: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
        }
    }
}
?>