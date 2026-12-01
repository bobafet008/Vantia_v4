-- Triggers y Eventos Programados para Desbaneos por Fecha y Eliminación de Cuentas (30 días)
-- Base de datos: BS_VANTIA

DELIMITER $$

-- ============================================================================
-- 1. TRIGGERS DE DESBANEO AUTOMÁTICO POR FECHA (BEFORE UPDATE)
-- ============================================================================
DROP TRIGGER IF EXISTS trg_usuarios_men_desbaneo_auto$$
CREATE TRIGGER trg_usuarios_men_desbaneo_auto
BEFORE UPDATE ON usuarios_men
FOR EACH ROW
BEGIN
    IF NEW.baneado = 1 AND NEW.baneado_hasta IS NOT NULL AND NEW.baneado_hasta <= NOW() THEN
        SET NEW.baneado = 0;
        SET NEW.baneado_hasta = NULL;
        SET NEW.motivo_baneo = NULL;
        SET NEW.intentos_fallidos = 0;
    END IF;
END$$

DROP TRIGGER IF EXISTS trg_usuarios_may_desbaneo_auto$$
CREATE TRIGGER trg_usuarios_may_desbaneo_auto
BEFORE UPDATE ON usuarios_may
FOR EACH ROW
BEGIN
    IF NEW.baneado = 1 AND NEW.baneado_hasta IS NOT NULL AND NEW.baneado_hasta <= NOW() THEN
        SET NEW.baneado = 0;
        SET NEW.baneado_hasta = NULL;
        SET NEW.motivo_baneo = NULL;
        SET NEW.intentos_fallidos = 0;
    END IF;
END$$

DROP TRIGGER IF EXISTS trg_empresas_desbaneo_auto$$
CREATE TRIGGER trg_empresas_desbaneo_auto
BEFORE UPDATE ON empresas
FOR EACH ROW
BEGIN
    IF NEW.baneado = 1 AND NEW.baneado_hasta IS NOT NULL AND NEW.baneado_hasta <= NOW() THEN
        SET NEW.baneado = 0;
        SET NEW.baneado_hasta = NULL;
        SET NEW.motivo_baneo = NULL;
        SET NEW.intentos_fallidos = 0;
    END IF;
END$$

DROP TRIGGER IF EXISTS trg_emprendimientos_desbaneo_auto$$
CREATE TRIGGER trg_emprendimientos_desbaneo_auto
BEFORE UPDATE ON emprendimientos
FOR EACH ROW
BEGIN
    IF NEW.baneado = 1 AND NEW.baneado_hasta IS NOT NULL AND NEW.baneado_hasta <= NOW() THEN
        SET NEW.baneado = 0;
        SET NEW.baneado_hasta = NULL;
        SET NEW.motivo_baneo = NULL;
        SET NEW.intentos_fallidos = 0;
    END IF;
END$$

-- ============================================================================
-- 2. TRIGGERS DE AUDITORÍA DE DESBANEO POR FECHA (AFTER UPDATE)
-- ============================================================================
DROP TRIGGER IF EXISTS trg_usuarios_men_log_desbaneo$$
CREATE TRIGGER trg_usuarios_men_log_desbaneo
AFTER UPDATE ON usuarios_men
FOR EACH ROW
BEGIN
    IF OLD.baneado = 1 AND NEW.baneado = 0 AND OLD.baneado_hasta IS NOT NULL AND OLD.baneado_hasta <= NOW() THEN
        INSERT INTO registros_admin (usuario_men_id, tipo_evento, titulo, descripcion, usuario_afectado)
        VALUES (
            NEW.id,
            'desbaneo',
            'Desbaneo Automático (Expirado)',
            LEFT(CONCAT('Suspensión temporal cumplida para: ', COALESCE(NEW.nombre, CONCAT('ID ', NEW.id))), 80),
            LEFT(COALESCE(NEW.correo, NEW.nombre, CONCAT('ID ', NEW.id)), 50)
        );
    END IF;
END$$

DROP TRIGGER IF EXISTS trg_usuarios_may_log_desbaneo$$
CREATE TRIGGER trg_usuarios_may_log_desbaneo
AFTER UPDATE ON usuarios_may
FOR EACH ROW
BEGIN
    IF OLD.baneado = 1 AND NEW.baneado = 0 AND OLD.baneado_hasta IS NOT NULL AND OLD.baneado_hasta <= NOW() THEN
        INSERT INTO registros_admin (usuario_may_id, tipo_evento, titulo, descripcion, usuario_afectado)
        VALUES (
            NEW.id,
            'desbaneo',
            'Desbaneo Automático (Expirado)',
            LEFT(CONCAT('Suspensión temporal cumplida para: ', COALESCE(NEW.nombre, CONCAT('ID ', NEW.id))), 80),
            LEFT(COALESCE(NEW.correo, NEW.nombre, CONCAT('ID ', NEW.id)), 50)
        );
    END IF;
END$$

DROP TRIGGER IF EXISTS trg_empresas_log_desbaneo$$
CREATE TRIGGER trg_empresas_log_desbaneo
AFTER UPDATE ON empresas
FOR EACH ROW
BEGIN
    IF OLD.baneado = 1 AND NEW.baneado = 0 AND OLD.baneado_hasta IS NOT NULL AND OLD.baneado_hasta <= NOW()
       AND COALESCE(NEW.tipo_cuenta, '') != 'emprendimiento' THEN
        INSERT INTO registros_admin (empresa_id, tipo_evento, titulo, descripcion, usuario_afectado)
        VALUES (
            NEW.id,
            'desbaneo',
            'Desbaneo Automático (Expirado)',
            LEFT(CONCAT('Suspensión temporal cumplida para: ', COALESCE(NEW.nombre, CONCAT('ID ', NEW.id))), 80),
            LEFT(COALESCE(NEW.correo, NEW.nombre, CONCAT('ID ', NEW.id)), 50)
        );
    END IF;
END$$

DROP TRIGGER IF EXISTS trg_emprendimientos_log_desbaneo$$
CREATE TRIGGER trg_emprendimientos_log_desbaneo
AFTER UPDATE ON emprendimientos
FOR EACH ROW
BEGIN
    IF OLD.baneado = 1 AND NEW.baneado = 0 AND OLD.baneado_hasta IS NOT NULL AND OLD.baneado_hasta <= NOW() THEN
        INSERT INTO registros_admin (emprendimiento_id, tipo_evento, titulo, descripcion, usuario_afectado)
        VALUES (
            NEW.id,
            'desbaneo',
            'Desbaneo Automático (Expirado)',
            LEFT(CONCAT('Suspensión temporal cumplida para: ', COALESCE(NEW.nombre, CONCAT('ID ', NEW.id))), 80),
            LEFT(COALESCE(NEW.correo, NEW.nombre, CONCAT('ID ', NEW.id)), 50)
        );
    END IF;
END$$

-- ============================================================================
-- 3. TRIGGERS DE ELIMINACIÓN PROGRAMADA POR FECHA (30 DÍAS)
-- ============================================================================
DROP TRIGGER IF EXISTS trg_cuentas_elim_fecha_default$$
CREATE TRIGGER trg_cuentas_elim_fecha_default
BEFORE INSERT ON cuentas_eliminadas_pendientes
FOR EACH ROW
BEGIN
    IF NEW.fecha_eliminacion_programada IS NULL THEN
        SET NEW.fecha_eliminacion_programada = DATE_ADD(NOW(), INTERVAL 30 DAY);
    END IF;
END$$

DROP TRIGGER IF EXISTS trg_cuentas_elim_bloquear_cuenta$$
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
END$$

DROP TRIGGER IF EXISTS trg_cuentas_elim_log_delete$$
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
END$$

-- ============================================================================
-- 4. EVENTOS PROGRAMADOS PARA EJECUTAR POR FECHA Y DISPARAR LOS TRIGGERS
-- ============================================================================
DROP EVENT IF EXISTS evt_desbaneo_por_fecha$$
CREATE EVENT evt_desbaneo_por_fecha
ON SCHEDULE EVERY 1 MINUTE
DO
BEGIN
    UPDATE usuarios_men SET baneado = baneado WHERE baneado = 1 AND baneado_hasta IS NOT NULL AND baneado_hasta <= NOW();
    UPDATE usuarios_may SET baneado = baneado WHERE baneado = 1 AND baneado_hasta IS NOT NULL AND baneado_hasta <= NOW();
    UPDATE empresas SET baneado = baneado WHERE baneado = 1 AND baneado_hasta IS NOT NULL AND baneado_hasta <= NOW();
    UPDATE emprendimientos SET baneado = baneado WHERE baneado = 1 AND baneado_hasta IS NOT NULL AND baneado_hasta <= NOW();
END$$

DROP EVENT IF EXISTS evt_eliminacion_por_fecha$$
CREATE EVENT evt_eliminacion_por_fecha
ON SCHEDULE EVERY 1 HOUR
DO
BEGIN
    DELETE u FROM usuarios_men u
    INNER JOIN cuentas_eliminadas_pendientes c ON c.tabla_origen = 'usuarios_men' AND c.entidad_id = u.id
    WHERE c.fecha_eliminacion_programada <= NOW();

    DELETE u FROM usuarios_may u
    INNER JOIN cuentas_eliminadas_pendientes c ON c.tabla_origen = 'usuarios_may' AND c.entidad_id = u.id
    WHERE c.fecha_eliminacion_programada <= NOW();

    DELETE e FROM empresas e
    INNER JOIN cuentas_eliminadas_pendientes c ON c.tabla_origen IN ('empresas', 'emprendimientos') AND c.entidad_id = e.id
    WHERE c.fecha_eliminacion_programada <= NOW();

    DELETE em FROM emprendimientos em
    INNER JOIN cuentas_eliminadas_pendientes c ON c.tabla_origen IN ('empresas', 'emprendimientos') AND c.entidad_id = em.id
    WHERE c.fecha_eliminacion_programada <= NOW();

    DELETE FROM cuentas_eliminadas_pendientes WHERE fecha_eliminacion_programada <= NOW();
END$$

DELIMITER ;
