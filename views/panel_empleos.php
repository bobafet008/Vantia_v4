<?php require __DIR__ . '/partials/header.php'; ?>

<section class="pagina-cabecera">
  <div class="contenedor">
    <span class="etiqueta">REGISTROS DE EMPLEOS</span>
    <h1>Registros de Empleos</h1>
    <p>Listado completo de todas las vacantes publicadas por empresas y emprendimientos, incluyendo empleos activos y desactivos.</p>

    <div style="margin-top:1rem; display:flex; gap:0.6rem; flex-wrap:wrap; align-items:center;">
      <a href="index.php?pagina=panel_admin" class="boton boton-sm boton-oscuro" style="display:inline-flex; align-items:center; gap:6px;">
        <svg style="width:14px; height:14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Volver a Panel Admin General
      </a>
      <a href="index.php?pagina=panel_registros" class="boton boton-sm" style="background:#1e40af; color:#ffffff; font-weight:700;">Registros de Usuarios</a>
      <a href="index.php?pagina=panel_reportes" class="boton boton-sm" style="background:#0f172a; color:#ffffff; font-weight:700;">Registro de Reportes</a>
      <a href="#empleos-eliminados" class="boton boton-sm" style="background:#fee2e2; color:#991b1b; font-weight:700;">Empleos Eliminados (<?= (int) ($totalEliminados ?? 0) ?>)</a>
      <a href="index.php?pagina=trabajos" class="boton boton-sm" style="background:#e2f5e8; color:#1f7a46;">Bolsa pública de empleos</a>
    </div>
  </div>
</section>

<section class="contenedor seccion">
  <?php if (!empty($exito)): ?><div class="mensaje-exito" style="margin-bottom:1.5rem;"><?= e($exito) ?></div><?php endif; ?>
  <?php if (!empty($error)): ?><div class="mensaje-error" style="margin-bottom:1.5rem;"><?= e($error) ?></div><?php endif; ?>

  <div class="tarjetas" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap:1rem; margin-bottom:2.5rem;">
    <div class="tarjeta">
      <span class="numero">01 · TOTAL EMPLEOS</span>
      <h2><?= (int) ($totalEmpleos ?? 0) ?></h2>
    </div>
    <div class="tarjeta" style="border-left:4px solid #16a34a;">
      <span class="numero">02 · EMPLEOS ACTIVOS</span>
      <h2 style="color:#16a34a;"><?= (int) ($totalActivos ?? 0) ?></h2>
    </div>
    <div class="tarjeta" style="border-left:4px solid #dc2626;">
      <span class="numero">03 · EMPLEOS DESACTIVOS</span>
      <h2 style="color:#dc2626;"><?= (int) ($totalDesactivos ?? 0) ?></h2>
    </div>
    <div class="tarjeta">
      <span class="numero">04 · POSTULACIONES</span>
      <h2><?= (int) ($totalPostulaciones ?? 0) ?></h2>
    </div>
    <div class="tarjeta" style="border-left:4px solid #b91c1c;">
      <span class="numero">05 · EMPLEOS ELIMINADOS</span>
      <h2 style="color:#b91c1c;"><?= (int) ($totalEliminados ?? 0) ?></h2>
    </div>
  </div>

  <div class="bloque-panel">
    <div class="titulo-seccion" style="display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:1rem; margin-bottom:1.2rem;">
      <div>
        <span class="etiqueta">VACANTES DE EMPRESAS</span>
        <h2>Todos los Empleos (Activos y Desactivos)</h2>
        <p class="texto-suave">Supervisión de ofertas laborales publicadas en la plataforma ordenadas de la más reciente a la más antigua.</p>
      </div>
      <span class="total-badge" id="contadorEmpleosVisibles"><?= (int) ($totalEmpleos ?? 0) ?> empleos registrados</span>
    </div>

    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:1.2rem; padding:12px 14px; background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px;">
      <div style="display:flex; gap:6px; flex-wrap:wrap; align-items:center;">
        <button type="button" class="boton-sm filtro-estado-btn activo" data-estado="todos" onclick="filtrarEmpleosEstado('todos', this)" style="background:#0f172a; color:#ffffff; font-weight:700;">
          Todos (<?= (int) ($totalEmpleos ?? 0) ?>)
        </button>
        <button type="button" class="boton-sm filtro-estado-btn" data-estado="activo" onclick="filtrarEmpleosEstado('activo', this)" style="background:#dcfce7; color:#166534; font-weight:700;">
          Activos (<?= (int) ($totalActivos ?? 0) ?>)
        </button>
        <button type="button" class="boton-sm filtro-estado-btn" data-estado="desactivo" onclick="filtrarEmpleosEstado('desactivo', this)" style="background:#fee2e2; color:#991b1b; font-weight:700;">
          Desactivos (<?= (int) ($totalDesactivos ?? 0) ?>)
        </button>
      </div>

      <div style="display:flex; gap:8px; align-items:center; flex:1; max-width:340px; min-width:220px;">
        <input type="text" id="buscadorEmpleosAdmin" oninput="aplicarFiltrosEmpleos()" placeholder="Buscar por título, empresa o categoría..." style="width:100%; height:36px; padding:6px 12px; border:1px solid #cbd5e1; border-radius:6px; font-size:13px; background:#ffffff;">
      </div>
    </div>

    <div class="tabla-contenedor">
      <table class="tabla-panel" id="tablaRegistrosEmpleos">
        <thead>
          <tr>
            <th>Empleo / Modalidad</th>
            <th>Empresa / Emprendimiento</th>
            <th>Ubicación y Salario</th>
            <th>Postulaciones</th>
            <th>Estado</th>
            <th>Fecha de Registro</th>
            <th>Acción</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($empleos)): ?>
            <tr>
              <td colspan="7" style="text-align:center; padding:2.5rem; color:#64748b;">
                No hay empleos registrados todavía en la plataforma.
              </td>
            </tr>
          <?php else: ?>
            <?php
              $mapaTipos = [
                'medio_tiempo' => 'Medio tiempo',
                'practicas' => 'Prácticas',
                'fines_semana' => 'Fines de semana',
                'remoto' => 'Remoto',
              ];
            ?>
            <?php foreach ($empleos as $emp): ?>
              <?php
                $esActivo = (int) ($emp['activo'] ?? 0) === 1;
                $estadoKey = $esActivo ? 'activo' : 'desactivo';
                $nombreEmpresa = !empty($emp['emprendimiento_nombre'])
                  ? $emp['emprendimiento_nombre']
                  : ($emp['empresa_nombre'] ?? 'Empresa sin nombre');
                $esEmprendimiento = !empty($emp['emprendimiento_id']) || (($emp['tipo_cuenta'] ?? '') === 'emprendimiento');
                $estaVerificada = $esEmprendimiento
                  ? !empty($emp['emprendimiento_verificado'])
                  : !empty($emp['empresa_verificada']);
                $tipoLegible = $mapaTipos[$emp['tipo'] ?? ''] ?? str_replace('_', ' ', (string) ($emp['tipo'] ?? ''));
                $textoBusqueda = mb_strtolower(
                  ($emp['titulo'] ?? '') . ' ' .
                  ($emp['categoria'] ?? '') . ' ' .
                  $nombreEmpresa . ' ' .
                  ($emp['ubicacion'] ?? ''),
                  'UTF-8'
                );
              ?>
              <tr class="fila-empleo-admin" data-estado="<?= $estadoKey ?>" data-busqueda="<?= e($textoBusqueda) ?>">
                <td>
                  <strong style="color:#0f172a; font-size:14px;"><?= e($emp['titulo']) ?></strong>
                  <div style="display:flex; gap:6px; flex-wrap:wrap; margin-top:4px;">
                    <span class="badge-menor" style="background:#eff6ff; color:#1e40af; font-weight:600;"><?= e($emp['categoria']) ?></span>
                    <span class="badge-menor" style="background:#f1f5f9; color:#334155; font-weight:600;"><?= e($tipoLegible) ?></span>
                  </div>
                  <?php if (!empty($emp['descripcion'])): ?>
                    <div style="font-size:12px; color:#64748b; margin-top:4px; max-width:320px;">
                      <?= e(mb_strimwidth((string) $emp['descripcion'], 0, 95, '...')) ?>
                    </div>
                  <?php endif; ?>
                </td>
                <td>
                  <strong style="color:#0f172a;"><?= e($nombreEmpresa) ?></strong>
                  <div style="display:flex; gap:5px; flex-wrap:wrap; margin-top:3px;">
                    <?php if ($esEmprendimiento): ?>
                      <span class="badge-menor" style="background:#fef3c7; color:#92400e; font-weight:700;">Emprendimiento</span>
                    <?php else: ?>
                      <span class="badge-menor" style="background:#dbeafe; color:#1e40af; font-weight:700;">Empresa</span>
                    <?php endif; ?>
                    <?php if ($estaVerificada): ?>
                      <span class="badge-menor" style="background:#dcfce7; color:#166534; font-weight:700;">Verificada</span>
                    <?php endif; ?>
                  </div>
                  <?php if (!empty($emp['empresa_correo'])): ?>
                    <div style="font-size:11.5px; color:#64748b; margin-top:3px;">
                      <a href="mailto:<?= e($emp['empresa_correo']) ?>" class="enlace-contacto"><?= e($emp['empresa_correo']) ?></a>
                    </div>
                  <?php endif; ?>
                </td>
                <td>
                  <div style="font-size:13px; color:#1e293b;">
                    <?= !empty($emp['ubicacion']) ? e($emp['ubicacion']) : '<span style="color:#94a3b8;">No especificada</span>' ?>
                  </div>
                  <div style="font-size:12px; color:#475569; margin-top:2px;">
                    <strong>Salario:</strong>
                    <?= !empty($emp['salario']) ? 'Bs. ' . number_format((float) $emp['salario'], 0, ',', '.') : 'A convenir' ?>
                  </div>
                </td>
                <td style="text-align:center;">
                  <span class="badge-menor" style="background:#f1f5f9; color:#0f172a; font-weight:700; font-size:12.5px;">
                    <?= (int) ($emp['total_postulaciones'] ?? 0) ?>
                  </span>
                </td>
                <td>
                  <?php if ($esActivo): ?>
                    <span class="badge" style="background:#dcfce7; color:#166534; font-weight:700;">Activo</span>
                  <?php else: ?>
                    <span class="badge" style="background:#fee2e2; color:#991b1b; font-weight:700;">Desactivo</span>
                  <?php endif; ?>
                </td>
                <td style="font-size:12px; color:#64748b; white-space:nowrap;">
                  <?= !empty($emp['registrado']) ? date('d/m/Y · H:i', strtotime($emp['registrado'])) : '-' ?>
                </td>
                <td style="white-space:nowrap;">
                  <form action="index.php?pagina=alternar_empleo_admin" method="post" style="display:inline;">
                    <input type="hidden" name="empleo_id" value="<?= (int) $emp['id'] ?>">
                    <?php if ($esActivo): ?>
                      <button type="submit" class="boton-sm" style="background:#dc2626; color:#ffffff; font-weight:700;" onclick="return confirm('¿Deseas desactivar el empleo «<?= e(addslashes($emp['titulo'])) ?>»?');">
                        Desactivar
                      </button>
                    <?php else: ?>
                      <button type="submit" class="boton-sm" style="background:#16a34a; color:#ffffff; font-weight:700;" onclick="return confirm('¿Deseas activar el empleo «<?= e(addslashes($emp['titulo'])) ?>»?');">
                        Activar
                      </button>
                    <?php endif; ?>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <div id="empleos-eliminados" class="bloque-panel" style="margin-top:2.5rem; padding-top:2rem; border-top:2px solid var(--linea);">
    <div class="titulo-seccion" style="display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:1rem; margin-bottom:1.2rem;">
      <div>
        <span class="etiqueta" style="background:#fee2e2; color:#991b1b;">HISTORIAL DE BAJAS</span>
        <h2>Empleos Eliminados</h2>
        <p class="texto-suave">Vacantes que fueron eliminadas por las empresas o emprendimientos en la plataforma.</p>
      </div>
      <span class="total-badge" id="contadorEliminadosVisibles" style="background:#fee2e2; color:#991b1b;">
        <?= (int) ($totalEliminados ?? 0) ?> empleos eliminados
      </span>
    </div>

    <div style="display:flex; justify-content:flex-end; align-items:center; margin-bottom:1.2rem; padding:12px 14px; background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px;">
      <div style="display:flex; gap:8px; align-items:center; width:100%; max-width:360px;">
        <input type="text" id="buscadorEmpleosEliminados" oninput="filtrarEmpleosEliminados()" placeholder="Buscar empleo eliminado por título, empresa o categoría..." style="width:100%; height:36px; padding:6px 12px; border:1px solid #cbd5e1; border-radius:6px; font-size:13px; background:#ffffff;">
      </div>
    </div>

    <div class="tabla-contenedor">
      <table class="tabla-panel" id="tablaEmpleosEliminados">
        <thead>
          <tr>
            <th>Empleo / Modalidad</th>
            <th>Empresa / Emprendimiento</th>
            <th>Ubicación y Salario</th>
            <th>Postulaciones</th>
            <th>Publicación</th>
            <th>Eliminado el</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($empleosEliminados)): ?>
            <tr>
              <td colspan="6" style="text-align:center; padding:2.5rem; color:#64748b;">
                No hay empleos eliminados registrados todavía.
              </td>
            </tr>
          <?php else: ?>
            <?php
              $mapaTiposElim = [
                'medio_tiempo' => 'Medio tiempo',
                'practicas' => 'Prácticas',
                'fines_semana' => 'Fines de semana',
                'remoto' => 'Remoto',
              ];
            ?>
            <?php foreach ($empleosEliminados as $elim): ?>
              <?php
                $esEmprElim = ($elim['tipo_cuenta'] ?? '') === 'emprendimiento' || !empty($elim['emprendimiento_id']);
                $tipoLegibleElim = $mapaTiposElim[$elim['tipo'] ?? ''] ?? str_replace('_', ' ', (string) ($elim['tipo'] ?? ''));
                $busquedaElim = mb_strtolower(
                  ($elim['titulo'] ?? '') . ' ' .
                  ($elim['categoria'] ?? '') . ' ' .
                  ($elim['empresa_nombre'] ?? '') . ' ' .
                  ($elim['ubicacion'] ?? ''),
                  'UTF-8'
                );
              ?>
              <tr class="fila-empleo-eliminado" data-busqueda="<?= e($busquedaElim) ?>">
                <td>
                  <strong style="color:#0f172a; font-size:14px;"><?= e($elim['titulo']) ?></strong>
                  <div style="display:flex; gap:6px; flex-wrap:wrap; margin-top:4px;">
                    <span class="badge-menor" style="background:#eff6ff; color:#1e40af; font-weight:600;"><?= e($elim['categoria']) ?></span>
                    <span class="badge-menor" style="background:#f1f5f9; color:#334155; font-weight:600;"><?= e($tipoLegibleElim) ?></span>
                  </div>
                  <?php if (!empty($elim['descripcion'])): ?>
                    <div style="font-size:12px; color:#64748b; margin-top:4px; max-width:320px;">
                      <?= e(mb_strimwidth((string) $elim['descripcion'], 0, 95, '...')) ?>
                    </div>
                  <?php endif; ?>
                </td>
                <td>
                  <strong style="color:#0f172a;"><?= e($elim['empresa_nombre']) ?></strong>
                  <div style="display:flex; gap:5px; flex-wrap:wrap; margin-top:3px;">
                    <?php if ($esEmprElim): ?>
                      <span class="badge-menor" style="background:#fef3c7; color:#92400e; font-weight:700;">Emprendimiento</span>
                    <?php else: ?>
                      <span class="badge-menor" style="background:#dbeafe; color:#1e40af; font-weight:700;">Empresa</span>
                    <?php endif; ?>
                  </div>
                  <?php if (!empty($elim['empresa_correo'])): ?>
                    <div style="font-size:11.5px; color:#64748b; margin-top:3px;">
                      <a href="mailto:<?= e($elim['empresa_correo']) ?>" class="enlace-contacto"><?= e($elim['empresa_correo']) ?></a>
                    </div>
                  <?php endif; ?>
                </td>
                <td>
                  <div style="font-size:13px; color:#1e293b;">
                    <?= !empty($elim['ubicacion']) ? e($elim['ubicacion']) : '<span style="color:#94a3b8;">No especificada</span>' ?>
                  </div>
                  <div style="font-size:12px; color:#475569; margin-top:2px;">
                    <strong>Salario:</strong>
                    <?= !empty($elim['salario']) ? 'Bs. ' . number_format((float) $elim['salario'], 0, ',', '.') : 'A convenir' ?>
                  </div>
                </td>
                <td style="text-align:center;">
                  <span class="badge-menor" style="background:#f1f5f9; color:#0f172a; font-weight:700; font-size:12.5px;">
                    <?= (int) ($elim['total_postulaciones'] ?? 0) ?>
                  </span>
                </td>
                <td style="font-size:12px; color:#64748b; white-space:nowrap;">
                  <?= !empty($elim['fecha_creacion']) ? date('d/m/Y · H:i', strtotime($elim['fecha_creacion'])) : '-' ?>
                </td>
                <td style="font-size:12px; color:#991b1b; font-weight:600; white-space:nowrap;">
                  <?= !empty($elim['eliminado_en']) ? date('d/m/Y · H:i', strtotime($elim['eliminado_en'])) : '-' ?>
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
  let estadoActualEmpleos = 'todos';

  function filtrarEmpleosEstado(estado, boton) {
    estadoActualEmpleos = estado;
    document.querySelectorAll('.filtro-estado-btn').forEach(function (btn) {
      btn.style.outline = 'none';
      btn.style.opacity = '0.8';
    });
    if (boton) {
      boton.style.outline = '2px solid #0f172a';
      boton.style.opacity = '1';
    }
    aplicarFiltrosEmpleos();
  }

  function aplicarFiltrosEmpleos() {
    const query = (document.getElementById('buscadorEmpleosAdmin')?.value || '').trim().toLowerCase();
    const filas = document.querySelectorAll('#tablaRegistrosEmpleos tbody tr.fila-empleo-admin');
    let visibles = 0;

    filas.forEach(function (fila) {
      const estado = fila.getAttribute('data-estado') || '';
      const texto = fila.getAttribute('data-busqueda') || '';
      const coincideEstado = (estadoActualEmpleos === 'todos') || (estado === estadoActualEmpleos);
      const coincideTexto = !query || texto.indexOf(query) !== -1;

      if (coincideEstado && coincideTexto) {
        fila.style.display = '';
        visibles++;
      } else {
        fila.style.display = 'none';
      }
    });

    const contador = document.getElementById('contadorEmpleosVisibles');
    if (contador) {
      contador.textContent = visibles + (visibles === 1 ? ' empleo visible' : ' empleos visibles');
    }
  }

  function filtrarEmpleosEliminados() {
    const query = (document.getElementById('buscadorEmpleosEliminados')?.value || '').trim().toLowerCase();
    const filas = document.querySelectorAll('#tablaEmpleosEliminados tbody tr.fila-empleo-eliminado');
    let visibles = 0;

    filas.forEach(function (fila) {
      const texto = fila.getAttribute('data-busqueda') || '';
      const coincide = !query || texto.indexOf(query) !== -1;
      fila.style.display = coincide ? '' : 'none';
      if (coincide) visibles++;
    });

    const contador = document.getElementById('contadorEliminadosVisibles');
    if (contador) {
      contador.textContent = visibles + (visibles === 1 ? ' empleo eliminado' : ' empleos eliminados');
    }
  }
</script>

<?php require __DIR__ . '/partials/footer.php'; ?>
