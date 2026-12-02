<?php require __DIR__ . '/partials/header.php'; ?>
<?php
  $esEmprendimiento = (($empresa['tipo_cuenta'] ?? '') === 'emprendimiento') || (($_SESSION['subtipo'] ?? '') === 'emprendimiento');
  $etiquetaCuenta = $esEmprendimiento ? 'Emprendimiento' : 'Empresa';
  $etiquetaRoe = $esEmprendimiento ? 'Foto del puesto / ROE' : 'Certificado / Código QR ROE';
?>

<section class="pagina-cabecera">
  <div class="contenedor">
    <span class="etiqueta">ESPACIO DE GESTIÓN · <?= strtoupper($etiquetaCuenta) ?></span>
    <h1>Mi Perfil</h1>
    <p>Administra el nombre del encargado, correo electrónico (Gmail), contraseña y documento ROE de tu <?= strtolower($etiquetaCuenta) ?>.</p>

    <div style="display:flex; gap:10px; margin-top:1.25rem; flex-wrap:wrap;">
      <a href="index.php?pagina=panel_empresa" class="boton boton-sm">Volver al Panel <?= $etiquetaCuenta ?></a>
      <a href="index.php?pagina=trabajos" class="boton boton-sm boton-oscuro">Ver bolsa pública de empleos</a>
    </div>
  </div>
</section>

<section class="contenedor seccion">
  <?php if (!empty($mensajeExito)): ?>
    <div class="mensaje-exito" style="margin-bottom:1.5rem; font-weight:600;">
      <?= e($mensajeExito) ?>
    </div>
  <?php endif; ?>

  <?php if (!empty($mensajeError)): ?>
    <div class="mensaje-error" style="margin-bottom:1.5rem; font-weight:600;">
      <?= e($mensajeError) ?>
    </div>
  <?php endif; ?>

  <div style="display:grid; grid-template-columns:320px 1fr; gap:28px; align-items:start;">

    <div style="background:white; border:1px solid var(--linea); border-radius:8px; padding:24px; box-shadow:0 1px 3px rgba(0,0,0,0.04);">
      <div style="display:flex; align-items:center; gap:12px; margin-bottom:1rem;">
        <div style="width:48px; height:48px; border-radius:50%; background:#14233d; color:#d5a347; display:flex; align-items:center; justify-content:center; font-weight:bold; font-size:1.2rem;">
          <?= strtoupper(substr($empresa['nombre'] ?? 'E', 0, 1)) ?>
        </div>
        <div>
          <h2 style="font-size:1.15rem; margin:0; color:var(--azul); font-family:Georgia, serif;"><?= e($empresa['nombre'] ?? '') ?></h2>
          <span style="font-size:0.8rem; color:var(--gris);">Cuenta de <?= $etiquetaCuenta ?></span>
        </div>
      </div>

      <div style="margin-bottom:1rem; padding-bottom:1rem; border-bottom:1px solid #f1f5f9;">
        <span class="tipo-badge empresa" style="font-size:11px; display:inline-block; margin-bottom:8px;">
          <?= $etiquetaCuenta ?> <?= !empty($empresa['verificada']) ? 'Verificada' : 'En revisión' ?>
        </span>
        <div style="font-size:0.85rem; color:#475569; margin-bottom:4px;">
          <strong>Encargado:</strong> <?= !empty($empresa['representante']) ? e($empresa['representante']) : 'No especificado' ?>
        </div>
        <div style="font-size:0.85rem; color:#475569; margin-bottom:4px;">
          <strong>Correo:</strong> <?= e($empresa['correo'] ?? '') ?>
        </div>
        <div style="font-size:0.85rem; color:#475569; margin-bottom:4px;">
          <strong>Teléfono:</strong> <?= !empty($empresa['telefono']) ? e($empresa['telefono']) : 'No registrado' ?>
        </div>
        <?php if (!empty($empresa['nit'])): ?>
          <div style="font-size:0.85rem; color:#475569;">
            <strong><?= $esEmprendimiento ? 'CI:' : 'NIT:' ?></strong> <?= e($empresa['nit']) ?>
          </div>
        <?php endif; ?>
      </div>

      <div style="display:flex; flex-direction:column; gap:8px; margin-top:1rem;">
        <a href="#seccionEncargado" style="font-size:0.85rem; color:var(--azul); text-decoration:none; padding:6px 0; border-bottom:1px dashed #e2e8f0; font-weight:600;">
          Nombre del Encargado
        </a>
        <a href="#seccionRoe" style="font-size:0.85rem; color:var(--azul); text-decoration:none; padding:6px 0; border-bottom:1px dashed #e2e8f0; font-weight:600;">
          Actualizar <?= $esEmprendimiento ? 'Foto / ROE' : 'ROE' ?>
        </a>
        <a href="#seccionCorreo" style="font-size:0.85rem; color:var(--azul); text-decoration:none; padding:6px 0; border-bottom:1px dashed #e2e8f0; font-weight:600;">
          Cambiar Correo (Gmail)
        </a>
        <a href="#seccionContrasena" style="font-size:0.85rem; color:var(--azul); text-decoration:none; padding:6px 0; font-weight:600;">
          Cambiar Contraseña
        </a>
      </div>
    </div>

    <div style="display:flex; flex-direction:column; gap:28px;">

      <div id="seccionEncargado" class="bloque-panel" style="background:white; border:1px solid var(--linea); border-radius:8px; padding:28px; box-shadow:0 1px 3px rgba(0,0,0,0.04);">
        <div class="titulo-seccion" style="margin-bottom:1rem;">
          <div>
            <span class="etiqueta">DATOS DE CONTACTO</span>
            <h2 style="font-size:1.4rem;">Nombre del Encargado</h2>
            <p class="texto-suave">Actualiza el nombre de la persona responsable o representante legal de la cuenta.</p>
          </div>
        </div>

        <form action="index.php?pagina=actualizar_encargado_empresa" method="post" style="gap:12px; max-width:540px;">
          <div>
            <label for="representante" style="font-weight:bold; font-size:0.85rem;">Nombre completo del encargado *</label>
            <input type="text" id="representante" name="representante" required maxlength="100" value="<?= e($empresa['representante'] ?? '') ?>" placeholder="Ej. María Fernanda López" style="margin-top:4px;">
          </div>

          <div style="margin-top:8px;">
            <button type="submit" class="boton boton-oscuro" style="padding:10px 18px;">
              Guardar nombre del encargado
            </button>
          </div>
        </form>
      </div>

      <div id="seccionRoe" class="bloque-panel" style="background:white; border:1px solid var(--linea); border-radius:8px; padding:28px; box-shadow:0 1px 3px rgba(0,0,0,0.04);">
        <div class="titulo-seccion" style="margin-bottom:1rem;">
          <div>
            <span class="etiqueta">DOCUMENTO DE RESPALDO</span>
            <h2 style="font-size:1.4rem;">Actualizar <?= $etiquetaRoe ?></h2>
            <p class="texto-suave">Sube una imagen actualizada (JPG o PNG, máx. 5MB) para mantener vigente tu respaldo en las ofertas laborales.</p>
          </div>
        </div>

        <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:16px; margin-bottom:1.5rem; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
          <div style="display:flex; align-items:center; gap:14px;">
            <?php if (!empty($empresa['roe'])): ?>
              <a href="<?= e(rutaArchivo($empresa['roe'])) ?>" target="_blank" title="Ver imagen actual">
                <img src="<?= e(rutaArchivo($empresa['roe'])) ?>" alt="<?= e($etiquetaRoe) ?>" style="width:72px; height:72px; object-fit:contain; background:#fff; border:1px solid #cbd5e1; border-radius:6px; padding:3px;">
              </a>
              <div>
                <span class="badge-estado badge-contratado" style="font-size:11px;">Imagen registrada</span>
                <div style="font-size:0.82rem; color:#475569; margin-top:4px; word-break:break-all;"><?= e(basename($empresa['roe'])) ?></div>
              </div>
            <?php else: ?>
              <span class="badge-estado badge-rechazado" style="font-size:11px;">Sin imagen registrada</span>
            <?php endif; ?>
          </div>
          <?php if (!empty($empresa['roe'])): ?>
            <a href="<?= e(rutaArchivo($empresa['roe'])) ?>" target="_blank" class="boton-sm boton-outline-oscuro">Ver tamaño completo</a>
          <?php endif; ?>
        </div>

        <form action="index.php?pagina=actualizar_roe_empresa" method="post" enctype="multipart/form-data" style="gap:12px; max-width:540px;">
          <div>
            <label for="roe_archivo" style="font-weight:bold; font-size:0.85rem;">Seleccionar nueva imagen (JPG, JPEG o PNG, máx. 5MB) *</label>
            <input type="file" id="roe_archivo" name="roe_archivo" accept=".jpg,.jpeg,.png,image/jpeg,image/png" required onchange="validarImagenRoe(this)" style="margin-top:4px; background:#fafafa;">
          </div>

          <div style="margin-top:8px;">
            <button type="submit" class="boton boton-oscuro" style="padding:10px 18px;">
              Actualizar <?= $esEmprendimiento ? 'Foto / ROE' : 'ROE' ?>
            </button>
          </div>
        </form>
      </div>

      <div id="seccionCorreo" class="bloque-panel" style="background:white; border:1px solid var(--linea); border-radius:8px; padding:28px; box-shadow:0 1px 3px rgba(0,0,0,0.04);">
        <div class="titulo-seccion" style="margin-bottom:1rem;">
          <div>
            <span class="etiqueta">CREDENCIALES DE ACCESO</span>
            <h2 style="font-size:1.4rem;">Cambiar Correo Electrónico (Gmail)</h2>
            <p class="texto-suave">Actualiza el correo con el que inicias sesión y recibes notificaciones.</p>
          </div>
        </div>

        <form action="index.php?pagina=cambiar_correo_empresa" method="post" style="gap:12px; max-width:540px;">
          <div>
            <label style="font-weight:bold; font-size:0.85rem;">Correo actual</label>
            <input type="text" value="<?= e($empresa['correo'] ?? '') ?>" disabled style="margin-top:4px; background:#f1f5f9; color:#64748b;">
          </div>

          <div>
            <label for="nuevo_correo" style="font-weight:bold; font-size:0.85rem;">Nuevo correo electrónico (Gmail) *</label>
            <input type="email" id="nuevo_correo" name="nuevo_correo" required maxlength="150" placeholder="nuevo.correo@gmail.com" style="margin-top:4px;">
          </div>

          <div>
            <label for="contrasena_confirm_correo" style="font-weight:bold; font-size:0.85rem;">Contraseña actual (por seguridad) *</label>
            <input type="password" id="contrasena_confirm_correo" name="contrasena_actual" required placeholder="Ingresa tu contraseña para autorizar el cambio" style="margin-top:4px;">
            <small style="display:block; color:var(--gris); margin-top:2px;">Requerimos tu contraseña actual para confirmar tu identidad.</small>
          </div>

          <div style="margin-top:8px;">
            <button type="submit" class="boton boton-oscuro" style="padding:10px 18px;">
              Guardar nuevo correo electrónico
            </button>
          </div>
        </form>
      </div>

      <div id="seccionContrasena" class="bloque-panel" style="background:white; border:1px solid var(--linea); border-radius:8px; padding:28px; box-shadow:0 1px 3px rgba(0,0,0,0.04);">
        <div class="titulo-seccion" style="margin-bottom:1rem;">
          <div>
            <span class="etiqueta">SEGURIDAD DE LA CUENTA</span>
            <h2 style="font-size:1.4rem;">Cambiar Contraseña</h2>
            <p class="texto-suave">Asegura tu cuenta actualizando periódicamente tu contraseña de ingreso.</p>
          </div>
        </div>

        <form action="index.php?pagina=cambiar_contrasena_empresa" method="post" id="formCambioPasswordEmpresa" style="gap:12px; max-width:540px;">
          <div>
            <label for="pass_actual_emp" style="font-weight:bold; font-size:0.85rem;">Contraseña actual *</label>
            <input type="password" id="pass_actual_emp" name="contrasena_actual" required placeholder="Tu contraseña actual" style="margin-top:4px;">
          </div>

          <div>
            <label for="pass_nueva_emp" style="font-weight:bold; font-size:0.85rem;">Nueva contraseña (mínimo 6 caracteres) *</label>
            <input type="password" id="pass_nueva_emp" name="nueva_contrasena" required minlength="6" placeholder="Mínimo 6 caracteres con mayúscula, minúscula, número y símbolo" style="margin-top:4px;">
            <small style="display:block; color:var(--gris); margin-top:2px;">Debe incluir al menos 1 mayúscula, 1 minúscula, 1 número y 1 carácter especial.</small>
            <div id="errorPolicyPanelEmp" class="mensaje-error" style="display:none; margin-top:6px; font-size:12px;"></div>
          </div>

          <div>
            <label for="pass_confirmar_emp" style="font-weight:bold; font-size:0.85rem;">Confirmar nueva contraseña *</label>
            <input type="password" id="pass_confirmar_emp" name="confirmar_nueva_contrasena" required minlength="6" placeholder="Vuelve a escribir la nueva contraseña" style="margin-top:4px;">
            <div id="errorMismatchPanelEmp" class="mensaje-error" style="display:none; margin-top:6px; font-size:12px;">Las contraseñas no coinciden.</div>
          </div>

          <div style="margin-top:8px;">
            <button type="submit" class="boton boton-oscuro" style="padding:10px 18px;">
              Actualizar contraseña
            </button>
          </div>
        </form>
      </div>

    </div>
  </div>
</section>

<script>
function validarImagenRoe(input) {
  if (input.files && input.files[0]) {
    const file = input.files[0];
    const extension = file.name.split('.').pop().toLowerCase();
    if (!['jpg', 'jpeg', 'png'].includes(extension)) {
      alert('Solo se admiten imágenes JPG, JPEG o PNG para el ROE.');
      input.value = '';
      return false;
    }
    if (file.size > 5 * 1024 * 1024) {
      alert('La imagen no debe exceder los 5MB de tamaño.');
      input.value = '';
      return false;
    }
  }
}

document.addEventListener('DOMContentLoaded', function() {
  const formPass = document.getElementById('formCambioPasswordEmpresa');
  const passNueva = document.getElementById('pass_nueva_emp');
  const passConfirm = document.getElementById('pass_confirmar_emp');
  const errorPass = document.getElementById('errorMismatchPanelEmp');
  const errorPolicy = document.getElementById('errorPolicyPanelEmp');

  function validarPolitica() {
    if (!passNueva) return true;
    const val = passNueva.value;
    if (!val) {
      if (errorPolicy) errorPolicy.style.display = 'none';
      passNueva.setCustomValidity('');
      return true;
    }
    const faltantes = [];
    if (!/[A-Z]/.test(val)) faltantes.push('1 mayúscula');
    if (!/[a-z]/.test(val)) faltantes.push('1 minúscula');
    if (!/[0-9]/.test(val)) faltantes.push('1 número');
    if (!/[^a-zA-Z0-9]/.test(val)) faltantes.push('1 carácter especial');
    if (val.length < 6) faltantes.push('mínimo 6 caracteres');

    if (faltantes.length > 0) {
      const msg = 'La contraseña requiere: ' + faltantes.join(', ') + '.';
      if (errorPolicy) {
        errorPolicy.textContent = msg;
        errorPolicy.style.display = 'block';
      }
      passNueva.setCustomValidity(msg);
      return false;
    }
    if (errorPolicy) errorPolicy.style.display = 'none';
    passNueva.setCustomValidity('');
    return true;
  }

  function validarCoincidencia() {
    if (passConfirm.value && passNueva.value !== passConfirm.value) {
      if (errorPass) errorPass.style.display = 'block';
      passConfirm.setCustomValidity('Las contraseñas no coinciden');
      return false;
    }
    if (errorPass) errorPass.style.display = 'none';
    passConfirm.setCustomValidity('');
    return true;
  }

  if (passNueva && passConfirm) {
    passNueva.addEventListener('input', function() {
      validarPolitica();
      if (passConfirm.value) validarCoincidencia();
    });
    passConfirm.addEventListener('input', validarCoincidencia);
  }

  if (formPass) {
    formPass.addEventListener('submit', function(e) {
      if (!validarPolitica()) {
        e.preventDefault();
        passNueva.focus();
      } else if (!validarCoincidencia()) {
        e.preventDefault();
        passConfirm.focus();
      }
    });
  }
});
</script>

<?php require __DIR__ . '/partials/footer.php'; ?>
