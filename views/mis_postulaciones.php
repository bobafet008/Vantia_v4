<?php require __DIR__ . '/partials/header.php'; ?>

<?php

$empresasContratado = [];
if (!empty($postulaciones)) {
    foreach ($postulaciones as $post) {
        if ($post['estado'] === 'contratado' && !empty($post['empresa_id'])) {
            $empresasContratado[$post['empresa_id']] = [
                'empresa_id'     => $post['empresa_id'],
                'empresa_nombre' => $post['empresa_nombre'],
                'empleo_titulo'  => $post['empleo_titulo'],
            ];
        }
    }
}
?>

<section class="pagina-cabecera">
  <div class="contenedor">
    <span class="etiqueta">PORTAL DEL EMPLEADO / CANDIDATO</span>
    <h1>Mis Postulaciones y Calificaciones</h1>
    <p>Revisa el estado de tus solicitudes y califica a las empresas donde trabajas.</p>
    
    <div style="display:flex; gap:10px; margin-top:1rem; flex-wrap:wrap;">
      <a href="index.php?pagina=panel_empleado" class="boton boton-sm" style="background:#e0e7ff; color:#3730a3;">Mi Perfil y CV</a>
      <a href="#solicitudes" class="boton boton-sm">Mis Postulaciones (<?= count($postulaciones ?? []) ?>)</a>
      <a href="#calificaciones" class="boton boton-sm boton-oscuro">Calificaciones a Empresas (<?= count($empresasContratado) ?>)</a>
      <a href="index.php?pagina=trabajos" class="boton boton-sm" style="background:#e2f5e8; color:#1f7a46;">Explorar más oportunidades</a>
    </div>
  </div>
</section>

<section class="contenedor seccion">
  <?php if (!empty($mensajeExito)): ?>
    <div class="mensaje-exito" style="margin-bottom:2rem;"><?= e($mensajeExito) ?></div>
  <?php endif; ?>

  <?php if (!empty($mensajeError)): ?>
    <div class="mensaje-error" style="margin-bottom:2rem;"><?= e($mensajeError) ?></div>
  <?php endif; ?>

  
  <div id="solicitudes" class="bloque-panel" style="margin-bottom:3.5rem;">
    <div class="titulo-seccion">
      <div>
        <span class="etiqueta">HISTORIAL DE APLICACIONES</span>
        <h2>Estado de tus postulaciones</h2>
      </div>
    </div>

    <?php if (empty($postulaciones)): ?>
      <div class="aviso">
        Aún no te has postulado a ninguna vacante. 
        <br><br>
        <a href="index.php?pagina=trabajos" class="boton boton-sm">Explorar oportunidades de empleo</a>
      </div>
    <?php else: ?>
      <div class="grilla-empleos">
        <?php foreach ($postulaciones as $post): ?>
          <article class="trabajo">
            <div class="trabajo-header">
              <span class="etiqueta-tipo"><?= e(str_replace('_', ' ', strtoupper($post['empleo_tipo']))) ?></span>
              <span class="etiqueta-cat"><?= e($post['categoria']) ?></span>
              <span class="badge-estado badge-<?= e($post['estado']) ?>">
                Estado: <?= ucfirst(e($post['estado'])) ?>
              </span>
            </div>

            <h2><?= e($post['empleo_titulo']) ?></h2>
            <p class="empresa-nombre" style="display:flex; align-items:center; flex-wrap:wrap; gap:6px;">
              <span>Empresa: <strong><?= e($post['empresa_nombre']) ?></strong></span>
              <?php if (!empty($post['calificacion_total']) && (int)$post['calificacion_total'] > 0): ?>
                <span class="badge-calificacion" title="Calificación promedio de la empresa: <?= number_format((float)$post['calificacion_promedio'], 1) ?> de 5 (<?= (int)$post['calificacion_total'] ?> evaluación<?= (int)$post['calificacion_total'] > 1 ? 'es' : '' ?>)" style="display:inline-flex; align-items:center; gap:4px; background:#fef3c7; color:#92400e; border:1px solid #fcd34d; font-size:0.78rem; font-weight:700; padding:2px 8px; border-radius:12px;">
                  <?= number_format((float)$post['calificacion_promedio'], 1) ?> / 5
                  <span style="font-size:0.7rem; color:#b45309; font-weight:500;">(<?= (int)$post['calificacion_total'] ?>)</span>
                </span>
              <?php else: ?>
                <span class="badge-calificacion-vacio" title="Esta empresa aún no cuenta con calificaciones registradas" style="display:inline-flex; align-items:center; gap:3px; background:#f1f5f9; color:#64748b; border:1px solid #e2e8f0; font-size:0.72rem; font-weight:600; padding:2px 7px; border-radius:12px;">
                  Sin calificar
                </span>
              <?php endif; ?>
            </p>

            <?php if (!empty($post['empresa_roe'])): ?>
              <div style="background:#f8fafc; border:1px solid #cbd5e1; border-radius:8px; padding:10px 14px; margin:12px 0; display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap;">
                <div style="display:flex; align-items:center; gap:12px;">
                  <a href="<?= e(rutaArchivo($post['empresa_roe'])) ?>" target="_blank" title="<?= (($post['empresa_tipo_cuenta'] ?? '') === 'emprendimiento') ? 'Ver foto del puesto' : 'Ver Certificado / Código QR ROE' ?>">
                    <img src="<?= e(rutaArchivo($post['empresa_roe'])) ?>" alt="<?= (($post['empresa_tipo_cuenta'] ?? '') === 'emprendimiento') ? 'Foto del puesto' : 'Certificado ROE' ?>" style="width:56px; height:56px; object-fit:contain; background:#fff; border:1px solid #94a3b8; border-radius:6px; padding:2px; box-shadow:0 1px 3px rgba(0,0,0,0.08); transition:transform 0.15s ease;" onmouseover="this.style.transform='scale(1.3)'" onmouseout="this.style.transform='scale(1)'">
                  </a>
                  <div>
                    <span style="font-weight:700; color:#0f172a; font-size:0.88rem; display:block;">
                      <?= (($post['empresa_tipo_cuenta'] ?? '') === 'emprendimiento') ? 'Foto del puesto registrada' : 'Certificado ROE Verificado' ?>
                    </span>
                    <span style="font-size:0.75rem; color:#64748b; display:block;">
                      <?= (($post['empresa_tipo_cuenta'] ?? '') === 'emprendimiento') ? 'Emprendimiento verificado en Vantia' : 'Registro Obligatorio de Empleadores · Ministerio de Trabajo' ?>
                    </span>
                    <?php if (!empty($post['empresa_nit'])): ?>
                      <span style="font-size:0.75rem; color:#475569;"><?= (($post['empresa_tipo_cuenta'] ?? '') === 'emprendimiento') ? 'CI:' : 'NIT:' ?> <code><?= e($post['empresa_nit']) ?></code></span>
                    <?php endif; ?>
                    <?php if (!empty($post['empresa_representante'])): ?>
                      <span style="font-size:0.75rem; color:#475569; margin-left:8px;">Rep: <strong><?= e($post['empresa_representante']) ?></strong></span>
                    <?php endif; ?>
                  </div>
                </div>
                <a href="<?= e(rutaArchivo($post['empresa_roe'])) ?>" target="_blank" class="boton-sm boton-outline" style="font-size:0.75rem; padding:4px 10px; border-color:#94a3b8; color:#1e293b;">
                  <?= (($post['empresa_tipo_cuenta'] ?? '') === 'emprendimiento') ? 'Ver foto del puesto' : 'Ver QR ROE' ?>
                </a>
              </div>
            <?php endif; ?>

            <div class="trabajo-meta">
              <?php if (!empty($post['coordenadas'])): ?>
                <div
                  id="mapa-postulacion-<?= (int) $post['id'] ?>"
                  class="mapa-leaflet-postulacion"
                  data-coordenadas="<?= e($post['coordenadas']) ?>"
                  data-titulo="<?= e($post['empleo_titulo']) ?>"
                  data-ubicacion="<?= e($post['ubicacion'] ?? '') ?>"
                  style="width: 100%; height: 200px; border-radius: 6px; border: 1px solid #cbd5e1; z-index: 1; margin-top: 6px;">
                </div>
              <?php endif; ?>
              <?php if (!empty($post['ubicacion'])): ?><span>Ubicación: <?= e($post['ubicacion']) ?></span><?php endif; ?>
              <?php if (!empty($post['salario'])): ?><span>Salario: <?= e($post['salario']) ?></span><?php endif; ?>
              <span>Fecha: <?= date('d/m/Y', strtotime($post['fecha_postulacion'])) ?></span>
            </div>

            <?php if (!empty($post['mensaje'])): ?>
              <p class="trabajo-dato"><strong>Tu mensaje enviado:</strong> <em>"<?= e($post['mensaje']) ?>"</em></p>
            <?php endif; ?>

            <div class="estado-explicacion">
              <?php if ($post['estado'] === 'pendiente'): ?>
                <small class="texto-suave">Tu solicitud fue enviada y está en espera de ser leída por la empresa.</small>
              <?php elseif ($post['estado'] === 'revision'): ?>
                <small class="texto-suave">La empresa está evaluando tu perfil laboral.</small>
              <?php elseif ($post['estado'] === 'entrevista'): ?>
                <small style="color: #065f46; font-weight:600; background:#d1fae5; padding:4px 8px; border-radius:3px; display:inline-block;">¡Felicitaciones! Has sido seleccionado para una entrevista. La empresa se contactará contigo.</small>
              <?php elseif ($post['estado'] === 'contratado'): ?>
                <small style="color: white; font-weight:bold; background:#10b981; padding:4px 8px; border-radius:3px; display:inline-block;">¡Contratado! Has superado el proceso de selección y trabajas con esta empresa.</small>
              <?php elseif ($post['estado'] === 'rechazado'): ?>
                <small class="texto-suave">Gracias por participar. En esta oportunidad el puesto ha sido cubierto.</small>
              <?php endif; ?>
            </div>

            
            <?php if ($post['estado'] === 'contratado' && !empty($post['empresa_id'])): ?>
              <div style="margin-top:14px; padding:10px 12px; background:#f0fdf4; border:1px solid #bbf7d0; border-radius:4px;">
                <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px;">
                  <div>
                    <strong style="color:#166534; font-size:12px;">Empresa donde trabajas</strong>
                    <?php if (isset($calificaciones[$post['empresa_id']])): ?>
                      <p style="margin:2px 0 0; font-size:12px; color:#14532d;">
                        Tu puntuación: <strong><?= (int)$calificaciones[$post['empresa_id']]['puntuacion'] ?> / 5</strong>
                      </p>
                    <?php else: ?>
                      <p style="margin:2px 0 0; font-size:12px; color:#166534;">Aún no has calificado esta empresa.</p>
                    <?php endif; ?>
                  </div>
                  <a href="#calif-empresa-<?= (int)$post['empresa_id'] ?>" class="boton-sm" style="background:#16a34a; color:white; font-size:11px;">
                    <?= isset($calificaciones[$post['empresa_id']]) ? 'Editar nota' : 'Calificar (0 a 5)' ?>
                  </a>
                </div>
              </div>
            <?php endif; ?>

            
            <?php if ($post['estado'] === 'pendiente'): ?>
              <div style="margin-top:14px; padding-top:10px; border-top:1px dashed var(--linea);">
                <form action="index.php?pagina=cancelar_postulacion" method="post" onsubmit="return confirm('¿Estás seguro de que deseas retirar esta postulación?');">
                  <input type="hidden" name="postulacion_id" value="<?= (int) $post['id'] ?>">
                  <button type="submit" class="boton-sm boton-peligro">Retirar postulación</button>
                </form>
              </div>
            <?php endif; ?>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>

  
  <div id="calificaciones" class="bloque-panel" style="padding-top:2rem; border-top:2px solid var(--linea);">
    <div class="titulo-seccion">
      <div>
        <span class="etiqueta">EVALUACIÓN DE EMPLEADORES</span>
        <h2>Calificaciones a la Empresa en donde trabajas</h2>
        <p class="texto-suave">Asigna un puntaje del <strong>0 al 5</strong> a tu empleador y déjanos tu opinión sobre el ambiente y cumplimiento de las condiciones pactadas.</p>
      </div>
    </div>

    <?php if (empty($empresasContratado)): ?>
      <div class="aviso" style="background:#f0f9ff; border-color:#bae6fd; color:#0369a1;">
        <strong style="display:block; margin-bottom:4px; font-size:13px;">Aún no tienes empresas donde trabajes registradas</strong>
        Esta sección de calificación se habilitará automáticamente en cuanto una empresa te seleccione como <strong>Contratado</strong>. Esto asegura que todas las puntuaciones sean de empleados reales.
      </div>
    <?php else: ?>
      <div class="grilla-empleos">
        <?php foreach ($empresasContratado as $emp): 
          $calif = $calificaciones[$emp['empresa_id']] ?? null;
          $puntuacion = $calif !== null ? (int)$calif['puntuacion'] : null;
        ?>
          <article class="trabajo" id="calif-empresa-<?= (int)$emp['empresa_id'] ?>" style="border-top: 3px solid #d5a347; background:#ffffff;">
            <div class="trabajo-header">
              <span class="etiqueta-verificada">Lugar de Trabajo Activo</span>
              <?php if ($puntuacion !== null): ?>
                <span class="badge-estado badge-contratado">Tu nota: <?= $puntuacion ?> / 5</span>
              <?php else: ?>
                <span class="badge-estado badge-pendiente">Pendiente de calificar</span>
              <?php endif; ?>
            </div>

            <h3 style="font: normal 22px Georgia,serif; color: var(--azul); margin: 8px 0 4px;"><?= e($emp['empresa_nombre']) ?></h3>
            <p style="font-size: 13px; color: var(--gris); margin-bottom: 14px;">Puesto contratado: <strong><?= e($emp['empleo_titulo']) ?></strong></p>

            <form action="index.php?pagina=guardar_calificacion" method="post" style="display:flex; flex-direction:column; gap:10px;">
              <input type="hidden" name="empresa_id" value="<?= (int)$emp['empresa_id'] ?>">

              <label style="font-size: 12px; font-weight: bold; color: var(--azul); margin-top:2px;">
                Puntaje asignado a la empresa (del 0 al 5) *:
              </label>

              
              <div style="display: grid; grid-template-columns: repeat(6, 1fr); gap: 6px;">
                <?php for ($i = 0; $i <= 5; $i++): ?>
                  <label style="display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 8px 4px; border: 1px solid <?= ($puntuacion === $i) ? '#d5a347' : '#d5d5d0' ?>; background: <?= ($puntuacion === $i) ? '#fbf6ec' : '#fafafa' ?>; border-radius: 4px; cursor: pointer; text-align: center; transition: all 0.2s;">
                    <input type="radio" name="puntuacion" value="<?= $i ?>" <?= ($puntuacion === $i) ? 'checked' : ($puntuacion === null && $i === 5 ? 'checked' : '') ?> required>
                    <span style="font-size: 14px; font-weight: bold; margin-top: 2px; color: var(--azul);"><?= $i ?></span>
                    <span style="font-size: 10px; color: var(--gris);"><?= ($i === 0 ? '0 pts' : $i . ' pts') ?></span>
                  </label>
                <?php endfor; ?>
              </div>

              <label for="comentario_<?= (int)$emp['empresa_id'] ?>" style="font-size: 12px; font-weight: bold; color: var(--azul); margin-top: 6px;">
                Comentario sobre el trato, ambiente laboral y cumplimiento (opcional):
              </label>
              <textarea id="comentario_<?= (int)$emp['empresa_id'] ?>" name="comentario" rows="3" style="width: 100%; padding: 8px 10px; border: 1px solid #d5d5d0; border-radius: 4px; font: 12px Arial;" placeholder="¿Cómo es el ambiente de trabajo? ¿Pagan puntualmente? ¿Respetan los horarios acordados?"><?= e($calif['comentario'] ?? '') ?></textarea>

              <div style="margin-top: 6px;">
                <button type="submit" class="boton-sm" style="background: var(--dorado); color: var(--azul); font-weight: bold; padding: 8px 16px; border:none; cursor:pointer;">
                  <?= $puntuacion !== null ? 'Actualizar mi Calificación' : 'Guardar Calificación (0 a 5)' ?>
                </button>
              </div>
            </form>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>

  <div style="margin-top:2.5rem; text-align:center;">
    <a href="index.php?pagina=trabajos" class="boton">Ver más oportunidades en Vantia</a>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
  if (typeof L === 'undefined') return;
  document.querySelectorAll('.mapa-leaflet-postulacion').forEach(function(el) {
    const coords = (el.getAttribute('data-coordenadas') || '').trim();
    const match = coords.match(/^(-?\d+(?:\.\d+)?)\s*,\s*(-?\d+(?:\.\d+)?)$/);
    if (!match) return;
    const lat = parseFloat(match[1]);
    const lng = parseFloat(match[2]);
    const titulo = el.getAttribute('data-titulo') || 'Ubicación';
    const ubicacion = el.getAttribute('data-ubicacion') || '';

    const map = L.map(el.id).setView([lat, lng], 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '&copy; OpenStreetMap contributors',
      maxZoom: 19
    }).addTo(map);

    const marker = L.marker([lat, lng]).addTo(map);
    if (titulo || ubicacion) {
      const popupEl = document.createElement('div');
      const strong = document.createElement('strong');
      strong.textContent = titulo;
      popupEl.appendChild(strong);
      if (ubicacion) {
        popupEl.appendChild(document.createElement('br'));
        popupEl.appendChild(document.createTextNode(ubicacion));
      }
      marker.bindPopup(popupEl);
    }
  });
});
</script>

<?php require __DIR__ . '/partials/footer.php'; ?>
