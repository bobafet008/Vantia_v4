<?php
class CuentaEliminada
{
    private $conexion;

    public function __construct($conexion)
    {
        $this->conexion = $conexion;
        $this->asegurarTabla();
        $this->asegurarTriggers();
    }

    private function asegurarTriggers()
    {
        try {
            $existentes = $this->conexion->query(
                "SELECT TRIGGER_NAME FROM information_schema.TRIGGERS WHERE TRIGGER_SCHEMA = DATABASE()"
            )->fetchAll(PDO::FETCH_COLUMN);
            $mapa = array_flip($existentes ?: []);

            $triggers = [
                'trg_cuentas_elim_fecha_default' => "
                    CREATE TRIGGER trg_cuentas_elim_fecha_default
                    BEFORE INSERT ON cuentas_eliminadas_pendientes
                    FOR EACH ROW
                    BEGIN
                        IF NEW.fecha_eliminacion_programada IS NULL THEN
                            SET NEW.fecha_eliminacion_programada = DATE_ADD(NOW(), INTERVAL 30 DAY);
                        END IF;
                    END
                ",
                'trg_cuentas_elim_bloquear_cuenta' => "
                    CREATE TRIGGER trg_cuentas_elim_bloquear_cuenta
                    AFTER INSERT ON cuentas_eliminadas_pendientes
                    FOR EACH ROW
                    BEGIN
                        IF NEW.tabla_origen = 'usuarios_men' THEN
                            UPDATE usuarios_men
                            SET baneado = 1, baneado_hasta = NULL, motivo_baneo = 'Cuenta programada para eliminación definitiva en 30 días.'
                            WHERE id = NEW.entidad_id;
                        ELSEIF NEW.tabla_origen = 'usuarios_may' THEN
                            UPDATE usuarios_may
                            SET baneado = 1, baneado_hasta = NULL, motivo_baneo = 'Cuenta programada para eliminación definitiva en 30 días.'
                            WHERE id = NEW.entidad_id;
                        ELSEIF NEW.tabla_origen = 'empresas' THEN
                            UPDATE empresas
                            SET baneado = 1, baneado_hasta = NULL, motivo_baneo = 'Cuenta programada para eliminación definitiva en 30 días.'
                            WHERE id = NEW.entidad_id;
                        ELSEIF NEW.tabla_origen = 'emprendimientos' THEN
                            UPDATE emprendimientos
                            SET baneado = 1, baneado_hasta = NULL, motivo_baneo = 'Cuenta programada para eliminación definitiva en 30 días.'
                            WHERE id = NEW.entidad_id;
                            UPDATE empresas
                            SET baneado = 1, baneado_hasta = NULL, motivo_baneo = 'Cuenta programada para eliminación definitiva en 30 días.'
                            WHERE id = NEW.entidad_id;
                        END IF;
                    END
                ",
                'trg_cuentas_elim_log_delete' => "
                    CREATE TRIGGER trg_cuentas_elim_log_delete
                    AFTER DELETE ON cuentas_eliminadas_pendientes
                    FOR EACH ROW
                    BEGIN
                        IF OLD.fecha_eliminacion_programada <= NOW() THEN
                            INSERT INTO registros_admin (admin_id, tipo_evento, titulo, descripcion, usuario_afectado)
                            VALUES (
                                OLD.admin_id,
                                'accion_admin',
                                'Eliminación Automática (30 días)',
                                LEFT(CONCAT('Cuenta eliminada por plazo cumplido: ', OLD.nombre), 80),
                                LEFT(COALESCE(OLD.correo, OLD.nombre, CONCAT('ID ', OLD.entidad_id)), 50)
                            );
                        END IF;
                    END
                ",
            ];

            foreach ($triggers as $nombre => $sql) {
                if (!isset($mapa[$nombre])) {
                    try {
                        $this->conexion->exec($sql);
                    } catch (Exception $eTrig) {
                        error_log("Error creando trigger $nombre: " . $eTrig->getMessage());
                    }
                }
            }
        } catch (Exception $e) {
            error_log('Error al asegurar triggers de cuentas_eliminadas_pendientes: ' . $e->getMessage());
        }
    }

    private function asegurarTabla()
    {
        try {
            $sql = "CREATE TABLE IF NOT EXISTS cuentas_eliminadas_pendientes (
                id INT AUTO_INCREMENT PRIMARY KEY,
                entidad_tipo ENUM('empresa', 'emprendimiento', 'menor', 'mayor') NOT NULL,
                entidad_id INT NOT NULL,
                tabla_origen VARCHAR(30) NOT NULL,
                nombre VARCHAR(120) NOT NULL,
                correo VARCHAR(120) DEFAULT NULL,
                telefono VARCHAR(30) DEFAULT NULL,
                admin_id INT DEFAULT NULL,
                motivo VARCHAR(255) DEFAULT NULL,
                fecha_eliminacion_programada DATETIME NOT NULL,
                registrado TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                UNIQUE KEY uniq_entidad (tabla_origen, entidad_id),
                INDEX (fecha_eliminacion_programada),
                INDEX (entidad_tipo)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci";
            $this->conexion->exec($sql);
        } catch (Exception $e) {
            error_log('Error al asegurar cuentas_eliminadas_pendientes: ' . $e->getMessage());
        }
    }

    public function programar($entidadTipo, $entidadId, $tablaOrigen, $nombre, $correo, $telefono, $adminId, $motivo = 'Eliminación programada por administrador (30 días)')
    {
        $sql = "INSERT INTO cuentas_eliminadas_pendientes
                    (entidad_tipo, entidad_id, tabla_origen, nombre, correo, telefono, admin_id, motivo, fecha_eliminacion_programada)
                VALUES
                    (:entidad_tipo, :entidad_id, :tabla_origen, :nombre, :correo, :telefono, :admin_id, :motivo, DATE_ADD(NOW(), INTERVAL 30 DAY))
                ON DUPLICATE KEY UPDATE
                    nombre = VALUES(nombre),
                    correo = VALUES(correo),
                    telefono = VALUES(telefono),
                    admin_id = VALUES(admin_id),
                    motivo = VALUES(motivo),
                    fecha_eliminacion_programada = DATE_ADD(NOW(), INTERVAL 30 DAY),
                    registrado = CURRENT_TIMESTAMP";

        $stmt = $this->conexion->prepare($sql);
        $stmt->execute([
            'entidad_tipo' => $entidadTipo,
            'entidad_id' => (int) $entidadId,
            'tabla_origen' => $tablaOrigen,
            'nombre' => substr((string) $nombre, 0, 120),
            'correo' => $correo ? substr((string) $correo, 0, 120) : null,
            'telefono' => $telefono ? substr((string) $telefono, 0, 30) : null,
            'admin_id' => $adminId ? (int) $adminId : null,
            'motivo' => substr((string) $motivo, 0, 255),
        ]);

        $this->actualizarEstadoBaneo($tablaOrigen, (int) $entidadId, 1, 'Cuenta programada para eliminación definitiva en 30 días.');

        $idPendiente = (int) $this->conexion->lastInsertId();
        if ($idPendiente <= 0) {
            $stmtId = $this->conexion->prepare('SELECT id FROM cuentas_eliminadas_pendientes WHERE tabla_origen = ? AND entidad_id = ? LIMIT 1');
            $stmtId->execute([$tablaOrigen, (int) $entidadId]);
            $idPendiente = (int) $stmtId->fetchColumn();
        }
        return $idPendiente > 0 ? $idPendiente : null;
    }

    public function obtenerPendientes()
    {
        $sql = "SELECT c.*,
                       ua.nombre AS admin_nombre,
                       GREATEST(0, DATEDIFF(c.fecha_eliminacion_programada, NOW())) AS dias_restantes
                FROM cuentas_eliminadas_pendientes c
                LEFT JOIN usuarios_admin ua ON ua.id = c.admin_id
                ORDER BY c.fecha_eliminacion_programada ASC, c.registrado DESC";
        return $this->conexion->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function restaurar($id)
    {
        $stmt = $this->conexion->prepare('SELECT * FROM cuentas_eliminadas_pendientes WHERE id = ? LIMIT 1');
        $stmt->execute([(int) $id]);
        $registro = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$registro) {
            return null;
        }

        $this->actualizarEstadoBaneo($registro['tabla_origen'], (int) $registro['entidad_id'], 0, null);

        $del = $this->conexion->prepare('DELETE FROM cuentas_eliminadas_pendientes WHERE id = ?');
        $del->execute([(int) $id]);

        return $registro;
    }

    public function eliminarDefinitivamente($id)
    {
        $stmt = $this->conexion->prepare('SELECT * FROM cuentas_eliminadas_pendientes WHERE id = ? LIMIT 1');
        $stmt->execute([(int) $id]);
        $registro = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$registro) {
            return null;
        }

        $entidadId = (int) $registro['entidad_id'];
        $tabla = $registro['tabla_origen'];

        if ($tabla === 'emprendimientos') {
            require_once __DIR__ . '/Emprendimiento.php';
            require_once __DIR__ . '/Empresa.php';
            (new Emprendimiento($this->conexion))->eliminar($entidadId);
            (new Empresa($this->conexion))->eliminar($entidadId);
        } elseif ($tabla === 'empresas') {
            require_once __DIR__ . '/Empresa.php';
            require_once __DIR__ . '/Emprendimiento.php';
            (new Empresa($this->conexion))->eliminar($entidadId);
            (new Emprendimiento($this->conexion))->eliminar($entidadId);
        } elseif ($tabla === 'usuarios_men') {
            require_once __DIR__ . '/UsuarioMen.php';
            (new UsuarioMen($this->conexion))->eliminar($entidadId);
        } elseif ($tabla === 'usuarios_may') {
            require_once __DIR__ . '/UsuarioMay.php';
            (new UsuarioMay($this->conexion))->eliminar($entidadId);
        }

        $del = $this->conexion->prepare('DELETE FROM cuentas_eliminadas_pendientes WHERE id = ?');
        $del->execute([(int) $id]);

        return $registro;
    }

    public function purgarVencidas()
    {
        try {
            $vencidas = $this->conexion->query('SELECT id FROM cuentas_eliminadas_pendientes WHERE fecha_eliminacion_programada <= NOW()')->fetchAll(PDO::FETCH_COLUMN);
            foreach ($vencidas as $id) {
                $this->eliminarDefinitivamente((int) $id);
            }
        } catch (Exception $e) {
            error_log('Error al purgar cuentas vencidas: ' . $e->getMessage());
        }
    }

    private function actualizarEstadoBaneo($tablaOrigen, $entidadId, $baneado, $motivo)
    {
        $tablasPermitidas = ['usuarios_men', 'usuarios_may', 'empresas', 'emprendimientos'];
        if (!in_array($tablaOrigen, $tablasPermitidas, true)) {
            return;
        }

        try {
            $stmt = $this->conexion->prepare("UPDATE {$tablaOrigen} SET baneado = ?, baneado_hasta = NULL, motivo_baneo = ? WHERE id = ?");
            $stmt->execute([(int) $baneado, $motivo, (int) $entidadId]);

            if ($tablaOrigen === 'emprendimientos') {
                $stmtEmp = $this->conexion->prepare("UPDATE empresas SET baneado = ?, baneado_hasta = NULL, motivo_baneo = ? WHERE id = ?");
                $stmtEmp->execute([(int) $baneado, $motivo, (int) $entidadId]);
            }
        } catch (Exception $e) {
            error_log('Error al actualizar estado de baneo en eliminación programada: ' . $e->getMessage());
        }
    }
}
