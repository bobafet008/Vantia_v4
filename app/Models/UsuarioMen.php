<?php
require_once __DIR__ . '/Tutor.php';

class UsuarioMen
{
    private $conexion;
    private $modeloTutor;

    public function __construct($conexion)
    {
        $this->conexion = $conexion;
        $this->modeloTutor = new Tutor($conexion);
        $this->asegurarColumnas();
    }

    private function asegurarColumnas()
    {
        try {
            $colPat = $this->conexion->query("SHOW COLUMNS FROM usuarios_men LIKE 'ap_paterno'")->fetch();
            if (!$colPat) {
                $this->conexion->exec("ALTER TABLE usuarios_men ADD COLUMN ap_paterno VARCHAR(15) NOT NULL DEFAULT '' AFTER nombre");
            } elseif (stripos($colPat['Type'] ?? '', 'varchar(15)') === false) {
                $this->conexion->exec("ALTER TABLE usuarios_men MODIFY COLUMN ap_paterno VARCHAR(15) NOT NULL DEFAULT ''");
            }
            $colMat = $this->conexion->query("SHOW COLUMNS FROM usuarios_men LIKE 'ap_materno'")->fetch();
            if (!$colMat) {
                $this->conexion->exec("ALTER TABLE usuarios_men ADD COLUMN ap_materno VARCHAR(15) NOT NULL DEFAULT '' AFTER ap_paterno");
            } elseif (stripos($colMat['Type'] ?? '', 'varchar(15)') === false) {
                $this->conexion->exec("ALTER TABLE usuarios_men MODIFY COLUMN ap_materno VARCHAR(15) NOT NULL DEFAULT ''");
            }
        } catch (Exception $e) {
        }
    }

    public function crear($datos)
    {
        $this->asegurarColumnas();
        $sql = 'INSERT INTO usuarios_men (
                    nombre, ap_paterno, ap_materno, correo, contrasena, telefono, fecha_nacimiento, cv_path, permiso_tutor_path
                ) VALUES (
                    :nombre, :ap_paterno, :ap_materno, :correo, :contrasena, :telefono, :fecha_nacimiento, :cv_path, :permiso_tutor_path
                )';
        $consulta = $this->conexion->prepare($sql);
        return $consulta->execute($datos);
    }

    public function crearConTutor($datosMenor, $datosTutor)
    {
        $this->crear($datosMenor);
        $usuarioMenId = (int) $this->conexion->lastInsertId();

        $this->modeloTutor->crear(
            $usuarioMenId,
            $datosTutor['nombre'] ?? '',
            $datosTutor['telefono'] ?? '',
            $datosTutor['relacion'] ?? 'Tutor legal',
            $datosTutor['ci'] ?? null,
            $datosTutor['correo'] ?? null,
            $datosTutor['ap_paterno'] ?? '',
            $datosTutor['ap_materno'] ?? ''
        );

        return $usuarioMenId;
    }

    public function buscarPorCorreo($correo)
    {
        $sql = 'SELECT un.*,
                       t.id AS tutor_id,
                       t.nombre AS tutor_nombre,
                       t.ap_paterno AS tutor_ap_paterno,
                       t.ap_materno AS tutor_ap_materno,
                       t.ci AS tutor_ci,
                       t.correo AS tutor_correo,
                       t.telefono AS tutor_telefono,
                       t.relacion AS tutor_relacion
                FROM usuarios_men un
                LEFT JOIN tutores t ON t.usuario_men_id = un.id
                WHERE un.correo = :correo
                LIMIT 1';
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute(['correo' => $correo]);
        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId($id)
    {
        $sql = 'SELECT un.*,
                       t.id AS tutor_id,
                       t.nombre AS tutor_nombre,
                       t.ap_paterno AS tutor_ap_paterno,
                       t.ap_materno AS tutor_ap_materno,
                       t.ci AS tutor_ci,
                       t.correo AS tutor_correo,
                       t.telefono AS tutor_telefono,
                       t.relacion AS tutor_relacion
                FROM usuarios_men un
                LEFT JOIN tutores t ON t.usuario_men_id = un.id
                WHERE un.id = :id
                LIMIT 1';
        $consulta = $this->conexion->prepare($sql);
        $consulta->execute(['id' => (int) $id]);
        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

    public function obtenerTodos()
    {
        $sql = 'SELECT un.*,
                       t.id AS tutor_id,
                       t.nombre AS tutor_nombre,
                       t.ap_paterno AS tutor_ap_paterno,
                       t.ap_materno AS tutor_ap_materno,
                       t.ci AS tutor_ci,
                       t.correo AS tutor_correo,
                       t.telefono AS tutor_telefono,
                       t.relacion AS tutor_relacion,
                       1 AS es_menor,
                       "menor" AS candidato_tipo
                FROM usuarios_men un
                LEFT JOIN tutores t ON t.usuario_men_id = un.id
                ORDER BY un.fecha_registro DESC';
        return $this->conexion->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function eliminar($id)
    {
        $sql = 'DELETE FROM usuarios_men WHERE id = :id';
        $consulta = $this->conexion->prepare($sql);
        return $consulta->execute(['id' => (int) $id]);
    }

    public function contar()
    {
        return (int) $this->conexion->query('SELECT COUNT(*) FROM usuarios_men')->fetchColumn();
    }
}
