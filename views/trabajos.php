<?php require __DIR__ . '/partials/header.php'; ?>

<section class="pagina-cabecera">
  <div class="contenedor">
    <span class="etiqueta">OPORTUNIDADES LABORALES VERIFICADAS</span>
    <h1>Explora trabajos para jóvenes.</h1>
    <p>Vacantes activas publicadas por empresas formales en Bolivia con condiciones claras de trabajo.</p>
  </div>
</section>

<section class="contenedor seccion">
  <?php if (!empty($mensajeExito)): ?>
    <div class="mensaje-exito" style="margin-bottom:2rem;"><?= e($mensajeExito) ?></div>
  <?php endif; ?>

  <?php if (!empty($mensajeError)): ?>
    <div class="mensaje-error" style="margin-bottom:2rem;"><?= e($mensajeError) ?></div>
  <?php endif; ?>

  
  <div class="barra-filtro" style="margin-bottom: 2rem;">
    <input type="text" id="buscadorEmpleos" placeholder="Buscar por título, categoría o ciudad (ej. Sopocachi, Ventas, Jr.)..." class="input-filtro">
    <button type="button" id="btnLimpiarFiltro" class="boton-sm boton-outline-oscuro" onclick="limpiarFiltro()">Limpiar</button>
  </div>

  <?php if (empty($empleos)): ?>
    <div class="aviso">Por el momento no hay vacantes activas. Vuelve pronto para ver nuevas oportunidades.</div>
  <?php else: ?>
    <div class="grilla-empleos" id="contenedorEmpleos">
      <?php foreach ($empleos as $empleo): ?>
        <?php 
          $yaPostulado = in_array((int)$empleo['id'], $postuladosIds ?? [], true);
        ?>
        <article class="trabajo card-empleo" data-texto="<?= strtolower(e($empleo['titulo'] . ' ' . $empleo['categoria'] . ' ' . $empleo['ubicacion'] . ' ' . $empleo['empresa'])) ?>">
          <div class="trabajo-header">
            <span class="etiqueta-tipo"><?= e(str_replace('_', ' ', strtoupper($empleo['tipo']))) ?></span>
            <span class="etiqueta-cat"><?= e($empleo['categoria']) ?></span>
            <?php if (!empty($empleo['verificada'])): ?>
              <span class="etiqueta-verificada">Empresa Verificada</span>
            <?php endif; ?>
          </div>

          <h2><?= e($empleo['titulo']) ?></h2>
          <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px; margin-bottom:8px;">
            <p class="empresa-nombre" style="margin:0; display:inline-flex; align-items:center; flex-wrap:wrap; gap:6px;">
              <strong><?= e($empleo['empresa']) ?></strong>
              <?php if (!empty($empleo['calificacion_total']) && (int)$empleo['calificacion_total'] > 0): ?>
                <span class="badge-calificacion" title="Calificación promedio de la empresa: <?= number_format((float)$empleo['calificacion_promedio'], 1) ?> de 5 (<?= (int)$empleo['calificacion_total'] ?> evaluación<?= (int)$empleo['calificacion_total'] > 1 ? 'es' : '' ?>)" style="display:inline-flex; align-items:center; gap:4px; background:#fef3c7; color:#92400e; border:1px solid #fcd34d; font-size:0.78rem; font-weight:700; padding:2px 8px; border-radius:12px;">
                  <?= number_format((float)$empleo['calificacion_promedio'], 1) ?> / 5
                  <span style="font-size:0.7rem; color:#b45309; font-weight:500;">(<?= (int)$empleo['calificacion_total'] ?>)</span>
                </span>
              <?php else: ?>
                <span class="badge-calificacion-vacio" title="Esta empresa aún no cuenta con calificaciones registradas" style="display:inline-flex; align-items:center; gap:3px; background:#f1f5f9; color:#64748b; border:1px solid #e2e8f0; font-size:0.72rem; font-weight:600; padding:2px 7px; border-radius:12px;">
                  Sin calificar
                </span>
              <?php endif; ?>
            </p>
            <?php if (!empty($empleo['roe'])): ?>
              <div style="display:inline-flex; align-items:center; gap:8px; background:#f8fafc; border:1px solid #e2e8f0; border-radius:6px; padding:3px 8px;">
                <a href="<?= e(rutaArchivo($empleo['roe'])) ?>" target="_blank" title="<?= (($empleo['tipo_cuenta'] ?? '') === 'emprendimiento') ? 'Ver foto del puesto' : 'Ver Certificado / Código QR ROE' ?>">
                  <img src="<?= e(rutaArchivo($empleo['roe'])) ?>" alt="<?= (($empleo['tipo_cuenta'] ?? '') === 'emprendimiento') ? 'Foto del puesto' : 'ROE QR' ?>" style="width:34px; height:34px; object-fit:contain; background:#fff; border:1px solid #cbd5e1; border-radius:4px; padding:1px; vertical-align:middle; transition:transform 0.15s ease;" onmouseover="this.style.transform='scale(1.8)'" onmouseout="this.style.transform='scale(1)'">
                </a>
                <span style="font-size:0.75rem; font-weight:600; color:#1e293b;"><?= (($empleo['tipo_cuenta'] ?? '') === 'emprendimiento') ? 'Foto del puesto' : 'ROE Verificado' ?></span>
              </div>
            <?php endif; ?>
          </div>

          <p class="trabajo-desc"><?= nl2br(e($empleo['descripcion'])) ?></p>

          <?php if (!empty($empleo['requisitos'])): ?>
            <p class="trabajo-dato"><strong>Requisitos:</strong> <?= nl2br(e($empleo['requisitos'])) ?></p>
          <?php endif; ?>

          <div class="trabajo-meta">
            <?php if (!empty($empleo['coordenadas'])): ?>
              <div
                id="mapa-empleo-<?= (int) $empleo['id'] ?>"
                class="mapa-leaflet-vista"
                data-coordenadas="<?= e($empleo['coordenadas']) ?>"
                data-titulo="<?= e($empleo['titulo']) ?>"
                data-ubicacion="<?= e($empleo['ubicacion'] ?? '') ?>"
                style="width: 100%; height: 220px; border-radius: 6px; border: 1px solid #cbd5e1; z-index: 1; margin-top: 6px;">
              </div>
            <?php endif; ?>
            <?php if (!empty($empleo['ubicacion'])): ?>
              <span>Ubicación: <?= e($empleo['ubicacion']) ?></span>
            <?php endif; ?>
            <?php if (!empty($empleo['salario'])): ?>
              <span>Salario: <?= e($empleo['salario']) ?></span>
            <?php endif; ?>
          </div>

          <div class="trabajo-acciones">
            <?php if (!empty($_SESSION['usuario_id']) && ($_SESSION['tipo'] ?? '') === 'empleado'): ?>
              <?php if ($yaPostulado): ?>
                <span class="badge-postulado">Ya te has postulado</span>
              <?php else: ?>
                <form action="index.php?pagina=postular" method="post" class="form-postular">
                  <input type="hidden" name="empleo_id" value="<?= (int) $empleo['id'] ?>">
                  <input type="text" name="mensaje" class="input-mensaje-postular" placeholder="Mensaje breve de presentación (opcional)">
                  <button type="submit" class="boton boton-sm">Postularme ahora</button>
                </form>
              <?php endif; ?>
            <?php elseif (empty($_SESSION['usuario_id'])): ?>
              <a href="index.php?pagina=login&tipo=empleado" class="boton boton-sm boton-oscuro">Inicia sesión para postularte</a>
            <?php elseif (($_SESSION['tipo'] ?? '') === 'empresa'): ?>
              <a href="index.php?pagina=panel_empresa" class="boton boton-sm boton-oscuro">Ir a mi Panel de Gestion</a>
            <?php elseif (($_SESSION['tipo'] ?? '') === 'admin'): ?>
              <a href="index.php?pagina=panel_admin" class="boton boton-sm boton-oscuro">Ir al Panel de Administración</a>
            <?php endif; ?>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
  if (typeof L !== 'undefined') {
    document.querySelectorAll('.mapa-leaflet-vista').forEach(function(el) {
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
  }

  const buscador = document.getElementById('buscadorEmpleos');
  const cards = document.querySelectorAll('.card-empleo');

  if (buscador) {
    buscador.addEventListener('input', function() {
      const term = this.value.toLowerCase().trim();
      cards.forEach(card => {
        const texto = card.getAttribute('data-texto') || '';
        if (texto.includes(term)) {
          card.style.display = 'block';
        } else {
          card.style.display = 'none';
        }
      });
    });
  }
});

function limpiarFiltro() {
  const buscador = document.getElementById('buscadorEmpleos');
  if (buscador) {
    buscador.value = '';
    buscador.dispatchEvent(new Event('input'));
  }
}
</script>

<?php require __DIR__ . '/partials/footer.php'; ?>
