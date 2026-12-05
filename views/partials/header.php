<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>VANTIA | Empleo Juvenil Verificado</title>

  <link rel="stylesheet" href="css/estilos.css">
  <link rel="stylesheet" href="assets/leaflet/leaflet.css">
  <script src="assets/leaflet/leaflet.js"></script>
  <script>
    if (typeof L !== 'undefined' && L.Icon && L.Icon.Default) {
      L.Icon.Default.imagePath = 'assets/leaflet/images/';
    }
  </script>
</head>
<body>
<header class="site-header">
  <nav class="contenedor menu">
    <a class="logo" href="index.php?pagina=inicio">VANTIA<span>.</span></a>
    
    <div class="links">
      <a href="index.php?pagina=inicio">Inicio</a>
      <?php if (($_SESSION['tipo'] ?? '') !== 'admin'): ?>
        <a href="index.php?pagina=trabajos">Oportunidades</a>
        <a href="index.php?pagina=soporte">Atención al Cliente</a>
      <?php endif; ?>
      
      <?php if (!empty($_SESSION['usuario_id'])): ?>
        <?php if ($_SESSION['tipo'] === 'empresa'): ?>
          <a href="index.php?pagina=panel_empresa"><strong>Panel Empresa</strong></a>
          <a href="index.php?pagina=mi_usuario_empresa"><strong>Mi Perfil</strong></a>
        <?php elseif ($_SESSION['tipo'] === 'empleado'): ?>
          <a href="index.php?pagina=panel_empleado"><strong>Mi Perfil</strong></a>
          <a href="index.php?pagina=mis_postulaciones"><strong>Mis Postulaciones</strong></a>
          <a href="index.php?pagina=mis_postulaciones#calificaciones"><strong>Calificaciones</strong></a>
        <?php elseif ($_SESSION['tipo'] === 'admin'): ?>
          <a href="index.php?pagina=panel_admin"><strong>Panel Admin</strong></a>
          <a href="index.php?pagina=panel_registros"><strong>Registros de Usuarios</strong></a>
          <a href="index.php?pagina=panel_empleos"><strong>Panel de Empleos</strong></a>
          <a href="index.php?pagina=panel_baneos"><strong>Registro de Baneos</strong></a>
          <a href="index.php?pagina=panel_reportes"><strong>Registro de Reportes</strong></a>
        <?php endif; ?>
      <?php else: ?>
        <a href="index.php?pagina=empleado">Jóvenes</a>
        <a href="index.php?pagina=empresa">Empresas</a>
      <?php endif; ?>
    </div>

    <div class="auth-bar">
      <?php if (!empty($_SESSION['usuario_id'])): ?>
        <span class="usuario-tag">
          <?= e($_SESSION['usuario'] ?? '') ?> 
          <small class="tipo-badge <?= e($_SESSION['tipo']) ?>"><?= ucfirst(e($_SESSION['subtipo'] ?? $_SESSION['tipo'])) ?></small>
        </span>
        <a class="boton-sm boton-outline" href="index.php?pagina=salir">Cerrar sesión</a>
      <?php else: ?>
        <a class="boton-sm" href="index.php?pagina=login">Iniciar sesión</a>
        <a class="boton-sm boton-destacado" href="index.php?pagina=registro_empleado">Registrarse</a>
      <?php endif; ?>
    </div>
  </nav>
</header>
<main>