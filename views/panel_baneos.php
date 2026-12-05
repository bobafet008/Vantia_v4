<?php require __DIR__ . '/partials/header.php'; ?>

<section class="pagina-cabecera">
  <div class="contenedor">
    <span class="etiqueta">AUDITORÍA Y SANCIONES</span>
    <h1>Registro de Baneos y Desbaneos</h1>
    <p>Historial completo de suspensiones manuales, bloqueos automáticos por intentos fallidos y desbaneos (manuales y por expiración).</p>

    <div style="margin-top:1rem; display:flex; gap:0.6rem; flex-wrap:wrap; align-items:center;">
      <a href="index.php?pagina=panel_admin" class="boton boton-sm boton-oscuro" style="display:inline-flex; align-items:center; gap:6px;">
        <svg style="width:14px; height:14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Volver a Panel Admin General
      </a>
      <a href="index.php?pagina=panel_registros" class="boton boton-sm" style="background:#1e40af; color:#ffffff; font-weight:700;">Registros de Usuarios</a>
      <a href="index.php?pagina=panel_empleos" class="boton boton-sm" style="background:#0f766e; color:#ffffff; font-weight:700;">Panel de Empleos</a>
      <a href="index.php?pagina=panel_reportes" class="boton boton-sm" style="background:#0f172a; color:#ffffff; font-weight:700;">Registro de Reportes</a>
    </div>
  </div>
</section>

<section class="contenedor seccion">
  <?php if (!empty($exito)): ?><div class="mensaje-exito" style="margin-bottom:1.5rem;"><?= e($exito) ?></div><?php endif; ?>
  <?php if (!empty($error)): ?><div class="mensaje-error" style="margin-bottom:1.5rem;"><?= e($error) ?></div><?php endif; ?>

  <div class="tarjetas" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap:1rem; margin-bottom:2.5rem;">
    <div class="tarjeta">
      <span class="numero">01 · TOTAL HISTORIAL</span>
      <h2><?= (int) ($totalEventos ?? 0) ?></h2>
    </div>
    <div class="tarjeta" style="border-left:4px solid #dc2626;">
      <span class="numero">02 · BANEOS Y BLOQUEOS</span>
      <h2 style="color:#dc2626;"><?= (int) ($totalBaneos ?? 0) ?></h2>
    </div>
    <div class="tarjeta" style="border-left:4px solid #16a34a;">
      <span class="numero">03 · DESBANEOS</span>
      <h2 style="color:#16a34a;"><?= (int) ($totalDesbaneos ?? 0) ?></h2>
    </div>
    <div class="tarjeta" style="border-left:4px solid #f59e0b;">
      <span class="numero">04 · SUSPENSIONES ACTIVAS</span>
      <h2 style="color:#b45309;"><?= (int) ($totalBaneosActivos ?? 0) ?></h2>
    </div>
  </div>

  <div class="bloque-panel">
    <div class="titulo-seccion" style="display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:1rem; margin-bottom:1.2rem;">
      <div>
        <span class="etiqueta">HISTORIAL DE MODERACIÓN</span>
        <h2>Eventos de Baneo y Desbaneo</h2>
        <p class="texto-suave">Ordenados del más reciente al más antiguo.</p>
      </div>
      <span class="total-badge" id="contadorBaneosVisibles"><?= (int) ($totalEventos ?? 0) ?> registros</span>
    </div>

    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:1.2rem; padding:12px 14px; background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px;">
      <div style="display:flex; gap:6px; flex-wrap:wrap; align-items:center;">
        <button type="button" class="boton-sm filtro-baneo-btn" data-tipo="todos" onclick="filtrarHistorialBaneos('todos', this)" style="background:#0f172a; color:#ffffff; font-weight:700; outline:2px solid #0f172a;">
          Todos (<?= (int) ($totalEventos ?? 0) ?>)
        </button>
        <button type="button" class="boton-sm filtro-baneo-btn" data-tipo="baneo" onclick="filtrarHistorialBaneos('baneo', this)" style="background:#fee2e2; color:#991b1b; font-weight:700; opacity:0.85;">
          Baneos / Bloqueos (<?= (int) ($totalBaneos ?? 0) ?>)
        </button>
        <button type="button" class="boton-sm filtro-baneo-btn" data-tipo="desbaneo" onclick="filtrarHistorialBaneos('desbaneo', this)" style="background:#dcfce7; color:#166534; font-weight:700; opacity:0.85;">
          Desbaneos (<?= (int) ($totalDesbaneos ?? 0) ?>)
        </button>
      </div>

      <div style="display:flex; gap:8px; align-items:center; flex:1; max-width:360px; min-width:220px;">
        <input type="text" id="buscadorBaneosAdmin" oninput="aplicarFiltrosBaneos()" placeholder="Buscar por usuario, correo, motivo o admin..." style="width:100%; height:36px; padding:6px 12px; border:1px solid #cbd5e1; border-radius:6px; font-size:13px; background:#ffffff;">
      </div>
    </div>

    <div class="tabla-contenedor">
      <table class="tabla-panel" id="tablaHistorialBaneos">
        <thead>
          <tr>
            <th>Evento</th>
            <th>Cuenta / Usuario Afectado</th>
            <th>Motivo y Detalle</th>
            <th>Ejecutado por</th>
            <th>Fecha y Hora</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($historialBaneos)): ?>
            <tr>
              <td colspan="5" style="text-align:center; padding:2.5rem; color:#64748b;">
                No hay eventos de baneo o desbaneo registrados todavía.
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($historialBaneos as $ev): ?>
              <?php
                $tipoEvento = $ev['tipo_evento'] ?? 'baneo';
                $grupoFiltro = ($tipoEvento === 'desbaneo') ? 'desbaneo' : 'baneo';

                $nombreCuenta = $ev['may_nombre']
                  ?? $ev['men_nombre']
                  ?? $ev['emp_nombre']
                  ?? $ev['empr_nombre']
                  ?? ($ev['usuario_afectado'] ?: 'Cuenta del sistema');
                $correoCuenta = $ev['may_correo']
                  ?? $ev['men_correo']
                  ?? $ev['emp_correo']
                  ?? $ev['empr_correo']
                  ?? (filter_var((string) ($ev['usuario_afectado'] ?? ''), FILTER_VALIDATE_EMAIL) ? $ev['usuario_afectado'] : '');

                if ($tipoEvento === 'desbaneo') {
                  $etiquetaEvento = 'Desbaneo';
                  $estiloBadge = 'background:#dcfce7; color:#166534; border:1px solid #bbf7d0;';
                } elseif ($tipoEvento === 'bloqueo_correo') {
                  $etiquetaEvento = 'Bloqueo automático';
                  $estiloBadge = 'background:#fef3c7; color:#92400e; border:1px solid #fde68a;';
                } else {
                  $etiquetaEvento = 'Baneo';
                  $estiloBadge = 'background:#fee2e2; color:#991b1b; border:1px solid #fecaca;';
                }

                $ejecutor = !empty($ev['admin_nombre']) ? $ev['admin_nombre'] : 'Sistema / Automático';
                $busqueda = mb_strtolower(
                  $etiquetaEvento . ' ' .
                  $nombreCuenta . ' ' .
                  $correoCuenta . ' ' .
                  ($ev['usuario_afectado'] ?? '') . ' ' .
                  ($ev['titulo'] ?? '') . ' ' .
                  ($ev['descripcion'] ?? '') . ' ' .
                  $ejecutor,
                  'UTF-8'
                );
              ?>
              <tr class="fila-baneo-admin" data-tipo="<?= $grupoFiltro ?>" data-busqueda="<?= e($busqueda) ?>">
                <td style="white-space:nowrap;">
                  <span class="badge-menor" style="<?= $estiloBadge ?> font-weight:700;">
                    <?= e($etiquetaEvento) ?>
                  </span>
                </td>
                <td>
                  <strong style="color:#0f172a; font-size:13.5px;"><?= e($nombreCuenta) ?></strong>
                  <?php if (!empty($correoCuenta)): ?>
                    <div style="font-size:12px; color:#64748b; margin-top:2px;">
                      <a href="mailto:<?= e($correoCuenta) ?>" class="enlace-contacto"><?= e($correoCuenta) ?></a>
                    </div>
                  <?php elseif (!empty($ev['usuario_afectado']) && $ev['usuario_afectado'] !== $nombreCuenta): ?>
                    <div style="font-size:12px; color:#64748b; margin-top:2px;"><?= e($ev['usuario_afectado']) ?></div>
                  <?php endif; ?>
                </td>
                <td>
                  <strong style="color:#1e293b; font-size:13px;"><?= e($ev['titulo'] ?? '') ?></strong>
                  <?php if (!empty($ev['descripcion'])): ?>
                    <div style="font-size:12.5px; color:#475569; margin-top:3px; line-height:1.4;">
                      <?= e($ev['descripcion']) ?>
                    </div>
                  <?php endif; ?>
                </td>
                <td style="font-size:12.5px; color:#334155; white-space:nowrap;">
                  <?= e($ejecutor) ?>
                </td>
                <td style="font-size:12px; color:#64748b; white-space:nowrap;">
                  <?= !empty($ev['fecha_registro']) ? date('d/m/Y · H:i:s', strtotime($ev['fecha_registro'])) : '-' ?>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<script>
  let tipoBaneoActual = 'todos';

  function filtrarHistorialBaneos(tipo, boton) {
    tipoBaneoActual = tipo;
    document.querySelectorAll('.filtro-baneo-btn').forEach(function (btn) {
      btn.style.outline = 'none';
      btn.style.opacity = '0.85';
    });
    if (boton) {
      boton.style.outline = '2px solid #0f172a';
      boton.style.opacity = '1';
    }
    aplicarFiltrosBaneos();
  }

  function aplicarFiltrosBaneos() {
    const query = (document.getElementById('buscadorBaneosAdmin')?.value || '').trim().toLowerCase();
    const filas = document.querySelectorAll('#tablaHistorialBaneos tbody tr.fila-baneo-admin');
    let visibles = 0;

    filas.forEach(function (fila) {
      const tipo = fila.getAttribute('data-tipo') || '';
      const texto = fila.getAttribute('data-busqueda') || '';
      const coincideTipo = (tipoBaneoActual === 'todos') || (tipo === tipoBaneoActual);
      const coincideTexto = !query || texto.indexOf(query) !== -1;

      if (coincideTipo && coincideTexto) {
        fila.style.display = '';
        visibles++;
      } else {
        fila.style.display = 'none';
      }
    });

    const contador = document.getElementById('contadorBaneosVisibles');
    if (contador) {
      contador.textContent = visibles + (visibles === 1 ? ' registro visible' : ' registros visibles');
    }
  }
</script>

<?php require __DIR__ . '/partials/footer.php'; ?>
