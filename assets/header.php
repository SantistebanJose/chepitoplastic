<?php
$esProducto = $esProducto ?? false;
$inicioHref = $esProducto ? 'index.php#inicio' : '#inicio';
$productosHref = $esProducto ? 'index.php#fabricamos' : '#fabricamos';
$coloresHref = $esProducto ? 'index.php#colores' : '#colores';
$sucursalesHref = $esProducto ? 'index.php#sucursales' : '#sucursales';
?>
<header class="top">
  <a class="logo" href="<?= htmlspecialchars($inicioHref, ENT_QUOTES, 'UTF-8') ?>">Plásticos <b>Chepito</b></a>
  <button class="menu-toggle" type="button" aria-label="Abrir menú" aria-expanded="false" aria-controls="siteNavigation">
    <span></span><span></span><span></span>
  </button>
  <nav id="siteNavigation" aria-label="Principal">
    <a href="<?= htmlspecialchars($productosHref, ENT_QUOTES, 'UTF-8') ?>">Productos</a>
    <a class="catalog-download" href="catalogo.php">Descargar catálogo PDF</a>
    <a href="<?= htmlspecialchars($coloresHref, ENT_QUOTES, 'UTF-8') ?>">Colores</a>
    <a href="<?= htmlspecialchars($sucursalesHref, ENT_QUOTES, 'UTF-8') ?>">Sucursales</a>
  </nav>
</header>
<script>
(() => {
  const header = document.querySelector('.top');
  const button = header?.querySelector('.menu-toggle');
  const nav = header?.querySelector('#siteNavigation');
  if (!button || !nav) return;
  const closeMenu = () => {
    button.setAttribute('aria-expanded', 'false');
    button.setAttribute('aria-label', 'Abrir menú');
    header.classList.remove('menu-open');
  };
  button.addEventListener('click', () => {
    const open = button.getAttribute('aria-expanded') !== 'true';
    button.setAttribute('aria-expanded', String(open));
    button.setAttribute('aria-label', open ? 'Cerrar menú' : 'Abrir menú');
    header.classList.toggle('menu-open', open);
  });
  nav.addEventListener('click', event => {
    if (event.target.closest('a')) closeMenu();
  });
  document.addEventListener('click', event => {
    if (!header.contains(event.target)) closeMenu();
  });
  document.addEventListener('keydown', event => {
    if (event.key === 'Escape') closeMenu();
  });
})();
</script>
