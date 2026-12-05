<?php
class EmpleoEliminado
{
    private $conexion;

    public function __construct($conexion)
    {
        $this->conexion = $conexion;
        $this->asegurarTabla();
    }

    private function asegurarTabla()
    {
        try {
            $sql = "CREATE TABLE IF NOT EXISTS empleos_eliminados (
                id INT AUTO_INCREMENT PRIMARY KEY,
                empleo_id INT NOT NULL,
                empresa_id INT NOT NULL,
                emprendimiento_id INT DEFAULT NULL,
                empresa_nombre VARCHAR(120) NOT NULL,
                empresa_correo VARCHAR(120) DEFAULT NULL,
                tipo_cuenta VARCHAR(20) NOT NULL DEFAULT 'empresa',
                titulo VARCHAR(120) NOT NULL,
                categoria VARCHAR(60) NOT NULL,
                tipo VARCHAR(30) NOT NULL,
                descripcion TEXT DEFAULT NULL,
                requisitos TEXT DEFAULT NULL,
                salario BIGINT DEFAULT NULL,
                ubicacion VARCHAR(120) DEFAULT NULL,
                coordenadas VARCHAR(60) DEFAULT NULL,
                total_postulaciones INT NOT NULL DEFAULT 0,
                fecha_creacion DATETIME DEFAULT NULL,
                eliminado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX (empresa_id),
                INDEX (eliminado_en)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";
            $this->conexion->exec($sql);
        } catch (Exception $e) {
            error_log('Error al asegurar tabla empleos_eliminados: ' . $e->getMessage());
        }
    }

    public function registrar($datos)
    {
        $sql = 'INSERT INTO empleos_eliminados (
                    empleo_id, empresa_id, emprendimiento_id, empresa_nombre, empresa_correo,
                    tipo_cuenta, titulo, categoria, tipo, descripcion, requisitos,
                    salario, ubicacion, coordenadas, total_postulaciones, fecha_creacion
                ) VALUES (
                    :empleo_id, :empresa_id, :emprendimiento_id, :empresa_nombre, :empresa_correo,
                    :tipo_cuenta, :titulo, :categoria, :tipo, :descripcion, :requisitos,
                    :salario, :ubicacion, :coordenadas, :total_postulaciones, :fecha_creacion
                )';

        $stmt = $this->conexion->prepare($sql);
        $ok = $stmt->execute([
            'empleo_id'           => (int) $datos['id'],
            'empresa_id'          => (int) $datos['empresa_id'],
            'emprendimiento_id'   => !empty($datos['emprendimiento_id']) ? (int) $datos['emprendimiento_id'] : null,
            'empresa_nombre'      => $datos['empresa_nombre'] ?? 'Empresa sin nombre',
            'empresa_correo'      => $datos['empresa_correo'] ?? null,
            'tipo_cuenta'         => $datos['tipo_cuenta'] ?? 'empresa',
            'titulo'              => $datos['titulo'] ?? '',
            'categoria'           => $datos['categoria'] ?? '',
            'tipo'                => $datos['tipo'] ?? '',
            'descripcion'         => $datos['descripcion'] ?? null,
            'requisitos'          => $datos['requisitos'] ?? null,
            'salario'             => isset($datos['salario']) && $datos['salario'] !== '' ? $datos['salario'] : null,
            'ubicacion'           => $datos['ubicacion'] ?? null,
            'coordenadas'         => $datos['coordenadas'] ?? null,
            'total_postulaciones' => (int) ($datos['total_postulaciones'] ?? 0),
            'fecha_creacion'      => $datos['registrado'] ?? null,
        ]);

        if (!$ok) {
            return false;
        }

        $idInsertado = (int) $this->conexion->lastInsertId();
        return $idInsertado > 0 ? $idInsertado : true;
    }

    public function obtenerTodos()
    {
        $sql = 'SELECT * FROM empleos_eliminados ORDER BY eliminado_en DESC, id DESC';
        return $this->conexion->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}
