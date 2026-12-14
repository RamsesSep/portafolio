<?php 
class Modelo {
    /** @var string $rutaBD */
    private $rutaBD;
    /** @var PDO */
    private $pdo;

    public function __construct()
    {
        $this->rutaBD  = __DIR__ . '/../bd/base.db';
        $nueva = !file_exists($this->rutaBD);

        $this->pdo = new PDO('sqlite:' . $this->rutaBD);
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        
        if ($nueva) {
            $this->crearTablas();
        }
    }
    
    public function crearTablas()
    {
        $pdo = $this->pdo;

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS perfil (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                nombre TEXT NOT NULL,
                titulo_profesional TEXT NOT NULL,
                biografia TEXT NOT NULL,
                correo_contacto TEXT,
                telefono INTEGER,
                actualizado_en TEXT NOT NULL DEFAULT (datetime('now'))
            )
        ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS habilidades (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                nombre TEXT NOT NULL,
                categoria TEXT NOT NULL,
                nivel_porcentaje INTEGER CHECK (nivel_porcentaje BETWEEN 0 AND 100),
                orden_visual INTEGER NOT NULL DEFAULT 0
            )
        ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS proyectos (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                slug TEXT NOT NULL UNIQUE,
                titulo TEXT NOT NULL,
                resumen TEXT NOT NULL,
                descripcion TEXT NOT NULL,
                url_repositorio TEXT,
                url_demo TEXT,
                es_destacado INTEGER NOT NULL DEFAULT 0 CHECK (es_destacado IN (0, 1)),
                esta_publicado INTEGER NOT NULL DEFAULT 1 CHECK (esta_publicado IN (0, 1)),
                orden_visual INTEGER NOT NULL DEFAULT 0,
                creado_en TEXT NOT NULL DEFAULT (datetime('now')),
                actualizado_en TEXT NOT NULL DEFAULT (datetime('now'))
            )
        ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS bitacora_cambios (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                accion TEXT NOT NULL,
                tipo_entidad TEXT NOT NULL,
                entidad_id INTEGER,
                detalle TEXT,
                registrado_en TEXT NOT NULL DEFAULT (datetime('now'))
            )
        ");

        // echo "Tablas creadas correctamente en SQLite";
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

            // if ($stmt) {
                // echo "Conexión y escritura correcta en SQLite";
            // }

        } catch (PDOException $e) {
            echo 'Error SQLite: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
        }
    }
}
?>