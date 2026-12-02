<?php require __DIR__ . '/partials/header.php'; ?>

<section class="pagina-cabecera">
  <div class="contenedor">
    <span class="etiqueta">REGISTRO DE REPORTES</span>
    <h1>Registro de Reportes</h1>
    <p>Centro de generación de reportes diarios en PDF, métricas ejecutivas de la plataforma y registros de Atención al Cliente (Gmails recibidos).</p>

    <div style="margin-top:1rem; display:flex; gap:0.6rem; flex-wrap:wrap; align-items:center;">
      <a href="index.php?pagina=panel_admin" class="boton boton-sm boton-oscuro" style="display:inline-flex; align-items:center; gap:6px;">
        <svg style="width:14px; height:14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Volver a Panel Admin General
      </a>
      <a href="index.php?pagina=panel_registros" class="boton boton-sm" style="background:#1e40af; color:#ffffff; font-weight:700;">Registros de Usuarios</a>
      <a href="index.php?pagina=panel_empleos" class="boton boton-sm" style="background:#047857; color:#ffffff; font-weight:700;">Registros de Empleos</a>
      <a href="index.php?pagina=trabajos" class="boton boton-sm" style="background:#e2f5e8; color:#1f7a46;">Bolsa pública de empleos</a>
    </div>
  </div>
</section>

<section class="contenedor seccion">
  <?php if (!empty($exito)): ?><div class="mensaje-exito" style="margin-bottom:1.5rem;"><?= e($exito) ?></div><?php endif; ?>
  <?php if (!empty($error)): ?><div class="mensaje-error" style="margin-bottom:1.5rem;"><?= e($error) ?></div><?php endif; ?>

  <div class="bloque-panel" style="margin-bottom:2.2rem; background:#ffffff; border:1px solid #cbd5e1; border-left:4px solid #1e40af; border-radius:10px; padding:20px 24px; box-shadow:0 1px 3px rgba(0,0,0,0.04);">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px;">
      <div>
        <span class="etiqueta" style="background:#eff6ff; color:#1e40af; font-weight:800;">DOCUMENTO OFICIAL EN PDF</span>
        <h3 style="margin:6px 0 4px 0; font-size:1.25rem; color:#0f172a;">Generar Reporte Diario en PDF</h3>
        <p class="texto-suave" style="margin:0; font-size:13.5px; max-width:700px;">
          Selecciona una fecha para visualizar o descargar el reporte diario de actividad, altas de usuarios, suspensiones, desbaneos y acciones administrativas.
        </p>
      </div>

      <form action="index.php" method="get" target="_blank" style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
        <input type="hidden" name="pagina" value="pdf_reporte_diario">
        <div style="display:flex; flex-direction:column; gap:3px;">
          <label style="font-size:11.5px; font-weight:700; color:#475569; text-transform:uppercase;">Fecha del reporte:</label>
          <input type="date" name="fecha" value="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d') ?>" required style="height:38px; padding:6px 12px; border:1px solid #cbd5e1; border-radius:6px; font-size:13px;">
        </div>
        <div style="display:flex; gap:6px; align-items:flex-end; margin-top:17px;">
          <button type="submit" class="boton-sm boton-primario" style="height:38px; padding:0 18px; font-weight:700; display:inline-flex; align-items:center; gap:6px;">
            <svg style="width:14px; height:14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            Ver PDF del Día
          </button>
          <button type="submit" name="tipo" value="admin" class="boton-sm" style="height:38px; padding:0 14px; background:#eff6ff; color:#1e40af; border:1px solid #bfdbfe; font-weight:700; display:inline-flex; align-items:center; gap:5px;">
            PDF Acciones Admin
          </button>
          <button type="submit" name="descargar" value="1" class="boton-sm" style="height:38px; padding:0 14px; background:#f1f5f9; color:#1e293b; border:1px solid #cbd5e1; font-weight:600;">
            Descargar
          </button>
        </div>
      </form>
    </div>
  </div>

  <div class="tarjetas" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap:1rem; margin-bottom:2.5rem;">
    <div class="tarjeta">
      <span class="numero">01 · TOTAL USUARIOS</span>
      <h2><?= (int) ($totalUsuariosGlobal ?? 0) ?></h2>
    </div>
    <div class="tarjeta">
      <span class="numero">02 · VACANTES ACTIVAS</span>
      <h2><?= (int) ($totalEmpleos ?? 0) ?></h2>
    </div>
    <div class="tarjeta">
      <span class="numero">03 · POSTULACIONES</span>
      <h2><?= (int) ($totalPostulaciones ?? 0) ?></h2>
    </div>
    <div class="tarjeta">
      <span class="numero">04 · BANEOS ACTIVOS</span>
      <h2><?= (int) ($totalBaneosActivos ?? 0) ?></h2>
    </div>
    <div class="tarjeta">
      <span class="numero">05 · EVENTOS AUDITADOS</span>
      <h2><?= (int) ($totalRegistrosEventos ?? 0) ?></h2>
    </div>
    <div class="tarjeta">
      <span class="numero">06 · SOPORTE PENDIENTE</span>
      <h2><?= (int) ($totalSoportePendientes ?? 0) ?></h2>
    </div>
  </div>

  <div class="bloque-panel" style="margin-bottom:2.5rem;">
    <div class="titulo-seccion">
      <div>
        <span class="etiqueta">RESUMEN EJECUTIVO</span>
        <h2>Métricas Generales de la Plataforma</h2>
        <p class="texto-suave">Estado consolidado de verificaciones, menores de edad protegidos y movimiento laboral.</p>
      </div>
      <span class="total-badge"><?= (int) ($totalUsuariosGlobal ?? 0) ?> usuarios globales</span>
    </div>

    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(300px, 1fr)); gap:1.5rem;">
      <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:20px;">
        <h4 style="margin:0 0 14px 0; font-size:15px; color:#1e293b;">Validación y Verificación</h4>
        <div style="display:flex; justify-content:space-between; padding:9px 0; border-bottom:1px solid #e2e8f0; font-size:13.5px;">
          <span>Empresas Verificadas:</span>
          <strong><?= (int) ($empresasVerificadas ?? 0) ?> de <?= (int) ($totalEmpresas ?? 0) ?></strong>
        </div>
        <div style="display:flex; justify-content:space-between; padding:9px 0; border-bottom:1px solid #e2e8f0; font-size:13.5px;">
          <span>Emprendimientos Verificados:</span>
          <strong><?= (int) ($emprendimientosVerificados ?? 0) ?> de <?= (int) ($totalEmprendimientos ?? 0) ?></strong>
        </div>
        <div style="display:flex; justify-content:space-between; padding:9px 0; font-size:13.5px;">
          <span>Tutores Legales Registrados:</span>
          <strong><?= (int) ($totalTutores ?? 0) ?> tutores</strong>
        </div>
      </div>

      <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:20px;">
        <h4 style="margin:0 0 14px 0; font-size:15px; color:#1e293b;">Actividad y Seguridad</h4>
        <div style="display:flex; justify-content:space-between; padding:9px 0; border-bottom:1px solid #e2e8f0; font-size:13.5px;">
          <span>Altas en los últimos 7 días:</span>
          <strong>+<?= (int) ($nuevosUltimos7Dias ?? 0) ?> cuentas</strong>
        </div>
        <div style="display:flex; justify-content:space-between; padding:9px 0; border-bottom:1px solid #e2e8f0; font-size:13.5px;">
          <span>Jóvenes Menores (16-17 años):</span>
          <strong><?= (int) ($totalMenores ?? 0) ?> candidatos</strong>
        </div>
        <div style="display:flex; justify-content:space-between; padding:9px 0; font-size:13.5px;">
          <span>Jóvenes Mayores (18+ años):</span>
          <strong><?= (int) ($totalMayores ?? 0) ?> candidatos</strong>
        </div>
      </div>
    </div>
  </div>

  <div id="seccionAtencionCliente" class="bloque-panel" style="margin-top:3rem; margin-bottom:3rem;">
    <div class="titulo-seccion">
      <div>
        <span class="etiqueta" style="background:#f0fdf4; color:#166534; font-weight:800;">SOPORTE Y CONTACTO GMAIL</span>
        <h2>Registros de Atención al Cliente (Gmails Recibidos)</h2>
        <p class="texto-suave">Bandeja de auditoría y seguimiento de los correos Gmail enviados por usuarios y postulantes a través del formulario de Atención al Cliente.</p>
      </div>
      <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
        <div style="display:flex; gap:6px; align-items:center;">
          <label style="font-size:12px; font-weight:700; color:#475569;">Fecha:</label>
          <input type="date" onchange="filtrarPorFecha(this.value, 'tablaAtencionCliente')" style="padding:6px 10px; border:1px solid #cbd5e1; border-radius:6px; font-size:12.5px;">
          <button type="button" onclick="limpiarFiltroFecha('tablaAtencionCliente', this)" class="boton-sm" style="background:#f1f5f9; color:#475569; border:1px solid #cbd5e1; font-size:11.5px; padding:5px 9px;">Todas</button>
        </div>
        <input type="text" id="filtroAtencionCliente" placeholder="Buscar por nombre, correo, asunto..." onkeyup="filtrarTablaGenerica('filtroAtencionCliente', 'tablaAtencionCliente')" style="padding:7px 12px; border:1px solid #cbd5e1; border-radius:6px; font-size:13px; width:240px;">
        <span class="total-badge" style="background:#ecfdf5; color:#065f46; border:1px solid #a7f3d0;"><?= count($mensajesSoporte ?? []) ?> consultas</span>
        <?php if (!empty($totalSoportePendientes) && $totalSoportePendientes > 0): ?>
          <span class="total-badge" style="background:#fef3c7; color:#92400e; border:1px solid #fde68a; font-weight:800;"><?= (int) $totalSoportePendientes ?> pendiente(s)</span>
        <?php endif; ?>
      </div>
    </div>

    <div class="tabla-contenedor">
      <table class="tabla-panel" id="tablaAtencionCliente">
        <thead>
          <tr>
            <th>Remitente</th>
            <th>Correo Gmail</th>
            <th>Tipo de Usuario</th>
            <th>Asunto</th>
            <th>Detalle del Mensaje</th>
            <th>Estado</th>
            <th>Hora y Fecha</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($mensajesSoporte)): ?>
            <tr>
              <td colspan="8" style="text-align:center; padding:2.5rem; color:#64748b;">No hay mensajes o correos de Atención al Cliente registrados todavía.</td>
            </tr>
          <?php else: ?>
            <?php
              $fechaGrupoSoporte = null;
              foreach ($mensajesSoporte as $ms):
                $dia = !empty($ms['registrado']) ? date('Y-m-d', strtotime($ms['registrado'])) : 'sin_fecha';
                if ($dia !== $fechaGrupoSoporte):
                  $fechaGrupoSoporte = $dia;
            ?>
              <tr class="fila-separador-fecha" data-fecha="<?= e($dia) ?>">
                <td colspan="8" style="background:#f1f5f9; border-top:2px solid #cbd5e1; border-bottom:1px solid #cbd5e1; padding:9px 16px;">
                  <div style="display:flex; justify-content:space-between; align-items:center;">
                    <span style="font-weight:800; font-size:13px; color:#1e40af;">
                      <?= formatoFechaGrupo($dia) ?>
                    </span>
                    <div style="display:flex; align-items:center; gap:8px;">
                      <?php if ($dia !== 'sin_fecha'): ?>
                        <a href="index.php?pagina=pdf_reporte_diario&fecha=<?= urlencode($dia) ?>" target="_blank" class="boton-sm" style="background:#ffffff; color:#1e40af; border:1px solid #bfdbfe; font-size:11px; padding:3px 9px; font-weight:700; text-decoration:none; border-radius:4px;">
                          PDF del Día
                        </a>
                      <?php endif; ?>
                      <span style="font-size:11px; font-weight:700; color:#475569; background:#ffffff; padding:2px 8px; border-radius:4px; border:1px solid #cbd5e1;">
                        <?= $dia !== 'sin_fecha' ? date('d/m/Y', strtotime($dia)) : 'Sin fecha' ?>
                      </span>
                    </div>
                  </div>
                </td>
              </tr>
            <?php endif; ?>
              <tr class="fila-dato-fecha" data-fecha="<?= e($dia) ?>">
                <td>
                  <strong><?= e($ms['nombre']) ?></strong>
                </td>
                <td>
                  <a href="mailto:<?= e($ms['email']) ?>?subject=<?= urlencode('[Vantia Atención al Cliente] RE: ' . $ms['asunto']) ?>" style="color:#1d4ed8; font-weight:600; text-decoration:none; display:inline-flex; align-items:center; gap:4px;" title="Clic para redactar respuesta por correo">
                    <svg style="width:13px; height:13px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    <?= e($ms['email']) ?>
                  </a>
                </td>
                <td>
                  <span class="etiqueta" style="font-size:11px; background:#f1f5f9; color:#475569;"><?= e($ms['rol']) ?></span>
                </td>
                <td>
                  <strong><?= e($ms['asunto']) ?></strong>
                </td>
                <td>
                  <div style="font-size:12.5px; color:#334155; line-height:1.45; max-width:320px; word-break:break-word; background:#f8fafc; padding:6px 10px; border-radius:4px; border:1px solid #e2e8f0;">
                    <?= nl2br(e($ms['mensaje'])) ?>
                  </div>
                </td>
                <td>
                  <?php if (($ms['estado'] ?? 'pendiente') === 'respondido'): ?>
                    <span style="display:inline-flex; align-items:center; gap:4px; background:#dcfce7; color:#166534; font-weight:700; font-size:11px; padding:3px 8px; border-radius:4px; border:1px solid #bbf7d0;">
                      Respondido
                    </span>
                  <?php else: ?>
                    <span style="display:inline-flex; align-items:center; gap:4px; background:#fef3c7; color:#92400e; font-weight:700; font-size:11px; padding:3px 8px; border-radius:4px; border:1px solid #fde68a;">
                      Pendiente
                    </span>
                  <?php endif; ?>
                </td>
                <td style="font-size:12px; color:#64748b; white-space:nowrap;">
                  <?= date('H:i:s · d/m/Y', strtotime($ms['registrado'])) ?>
                </td>
                <td>
                  <div style="display:flex; gap:5px; align-items:center; flex-wrap:wrap;">
                    <a href="mailto:<?= e($ms['email']) ?>?subject=<?= urlencode('[Vantia Atención al Cliente] RE: ' . $ms['asunto']) ?>" class="boton-sm" style="background:#1e40af; color:#ffffff; font-weight:700; text-decoration:none; padding:4px 9px; border-radius:4px; font-size:11px; display:inline-flex; align-items:center; gap:4px;" title="Redactar correo de respuesta">
                      Responder Gmail
                    </a>
                    <?php if (($ms['estado'] ?? 'pendiente') === 'pendiente'): ?>
                      <form action="index.php?pagina=cambiar_estado_soporte" method="post" style="display:inline;">
                        <input type="hidden" name="id" value="<?= (int) $ms['id'] ?>">
                        <input type="hidden" name="estado" value="respondido">
                        <input type="hidden" name="origen" value="panel_reportes">
                        <button type="submit" class="boton-sm" style="background:#059669; color:#ffffff; border:none; padding:4px 8px; border-radius:4px; font-size:11px; font-weight:600; cursor:pointer;" title="Marcar como atendido y respondido">
                          Listo
                        </button>
                      </form>
                    <?php else: ?>
                      <form action="index.php?pagina=cambiar_estado_soporte" method="post" style="display:inline;">
                        <input type="hidden" name="id" value="<?= (int) $ms['id'] ?>">
                        <input type="hidden" name="estado" value="pendiente">
                        <input type="hidden" name="origen" value="panel_reportes">
                        <button type="submit" class="boton-sm" style="background:#f1f5f9; color:#475569; border:1px solid #cbd5e1; padding:4px 8px; border-radius:4px; font-size:11px; font-weight:600; cursor:pointer;" title="Reabrir a estado pendiente">
                          Reabrir
                        </button>
                      </form>
                    <?php endif; ?>
                  </div>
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
function filtrarTablaGenerica(inputId, tableId) {
  const input = document.getElementById(inputId);
  if (!input) return;
  const filtro = input.value.toLowerCase().trim();
  const tabla = document.getElementById(tableId);
  if (!tabla) return;
  const filas = tabla.getElementsByTagName('tr');

  for (let i = 1; i < filas.length; i++) {
    const fila = filas[i];
    if (fila.classList.contains('fila-separador-fecha')) {
      fila.style.display = (filtro === '') ? '' : 'none';
      continue;
    }
    const textoFila = fila.textContent || fila.innerText;
    fila.style.display = textoFila.toLowerCase().indexOf(filtro) > -1 ? '' : 'none';
  }
}

function filtrarPorFecha(fecha, tableId) {
  const tabla = document.getElementById(tableId);
  if (!tabla) return;
  const filas = tabla.querySelectorAll('tr[data-fecha]');
  filas.forEach(f => {
    f.style.display = (!fecha || f.getAttribute('data-fecha') === fecha) ? '' : 'none';
  });
}

function limpiarFiltroFecha(tableId, btn) {
  const contenedor = btn.parentElement;
  const input = contenedor.querySelector('input[type="date"]');
  if (input) input.value = '';
  filtrarPorFecha('', tableId);
}
</script>

<?php require __DIR__ . '/partials/footer.php'; ?>
