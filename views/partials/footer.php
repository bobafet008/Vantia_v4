</main>
<footer class="site-footer">
  <div class="contenedor footer-inner">
    <div>
      <a class="logo" href="index.php?pagina=inicio">VANTIA<span>.</span></a>
      <p style="margin: 4px 0 0; font-size: 11px; color: #94a3b8;">Oportunidades con confianza para jóvenes de Bolivia.</p>
    </div>
  </div>
</footer>
<?php if (!empty($_SESSION['usuario_id']) && ($_SESSION['tipo'] ?? '') !== 'admin'): ?>
<script>
(function() {
  let verificando = false;
  function comprobarEstadoCuenta() {
    if (verificando) return;
    verificando = true;
    fetch('index.php?pagina=verificar_estado_sesion', {
      method: 'GET',
      credentials: 'same-origin',
      cache: 'no-store'
    })
      .then(function(res) { return res.ok ? res.json() : null; })
      .then(function(data) {
        if (data && data.suspendido) {
          window.location.href = data.redirect || 'index.php?pagina=login';
        }
      })
      .catch(function() {})
      .finally(function() { verificando = false; });
  }

  setInterval(comprobarEstadoCuenta, 5000);
  window.addEventListener('focus', comprobarEstadoCuenta);
  document.addEventListener('visibilitychange', function() {
    if (!document.hidden) comprobarEstadoCuenta();
  });
})();
</script>
<?php endif; ?>
</body>
</html>
