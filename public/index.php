<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../app/helpers.php';

if (!empty($_SESSION['usuario_id']) && !empty($_SESSION['tabla_usuario']) && ($_GET['pagina'] ?? '') !== 'salir') {
    require_once __DIR__ . '/../config/database.php';
    $tablaActual = $_SESSION['tabla_usuario'];
    $tablasPermitidas = ['empresas', 'emprendimientos', 'usuarios_may', 'usuarios_men'];

    if (in_array($tablaActual, $tablasPermitidas, true)) {
        $uid = (int) $_SESSION['usuario_id'];
        $stmtBaneo = $conexion->prepare("SELECT baneado, baneado_hasta, motivo_baneo FROM $tablaActual WHERE id = ? LIMIT 1");
        $stmtBaneo->execute([$uid]);
        $cuentaActual = $stmtBaneo->fetch();

        if ((!$cuentaActual || !estaBaneado($cuentaActual)) && ($_SESSION['subtipo'] ?? '') === 'emprendimiento') {
            $tablaAlterna = ($tablaActual === 'empresas') ? 'emprendimientos' : 'empresas';
            $stmtAlt = $conexion->prepare("SELECT baneado, baneado_hasta, motivo_baneo FROM $tablaAlterna WHERE id = ? LIMIT 1");
            $stmtAlt->execute([$uid]);
            $cuentaAlt = $stmtAlt->fetch();
            if ($cuentaAlt && estaBaneado($cuentaAlt)) {
                $cuentaActual = $cuentaAlt;
            }
        }

        if ($cuentaActual && estaBaneado($cuentaActual)) {
            $msgBaneo = mensajeBaneo($cuentaActual);
            $_SESSION = [];
            if (session_id() !== '') {
                session_destroy();
            }
            session_start();
            $_SESSION['login_error'] = $msgBaneo;

            if (($_GET['pagina'] ?? '') === 'verificar_estado_sesion') {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode([
                    'activa' => false,
                    'suspendido' => true,
                    'mensaje' => $msgBaneo,
                    'redirect' => 'index.php?pagina=login',
                ]);
                exit;
            }

            header('Location: index.php?pagina=login');
            exit;
        }
    }
}

$rutas = require __DIR__ . '/../routes/web.php';

$pagina = $_GET['pagina'] ?? 'inicio';

if (!isset($rutas[$pagina])) {
    http_response_code(404);
    exit('La página solicitada no existe.');
}

[$controlador, $accion] = $rutas[$pagina];
require_once __DIR__ . '/../app/Controllers/' . $controlador . '.php';

$objeto = new $controlador();
$objeto->$accion();
