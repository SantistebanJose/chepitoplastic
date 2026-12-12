<?php
$esProducto = $esProducto ?? false;
$inicioHref = $esProducto ? 'index.php#inicio' : '#inicio';
$productosHref = $esProducto ? 'index.php#fabricamos' : '#fabricamos';
$coloresHref = $esProducto ? 'index.php#colores' : '#colores';
$sucursalesHref = $esProducto ? 'index.php#sucursales' : '#sucursales';
?>
<header class="top">
  <a class="logo" href="<?= htmlspecialchars($inicioHref, ENT_QUOTES, 'UTF-8') ?>">Plásticos <b>Chepito</b></a>
  <nav aria-label="Principal">
    <a href="<?= htmlspecialchars($productosHref, ENT_QUOTES, 'UTF-8') ?>">Productos</a>
    <a class="catalog-download" href="catalogo.php">Descargar catálogo PDF</a>
    <a href="<?= htmlspecialchars($coloresHref, ENT_QUOTES, 'UTF-8') ?>">Colores</a>
    <a href="<?= htmlspecialchars($sucursalesHref, ENT_QUOTES, 'UTF-8') ?>">Sucursales</a>
  </nav>
</header>
