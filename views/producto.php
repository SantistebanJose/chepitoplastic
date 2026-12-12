<?php
declare(strict_types=1);

$e = static fn($value): string => htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$whatsappHref = 'https://wa.me/51929441260?text=' . rawurlencode('Hola, quisiera información sobre sus productos.');
$producto = is_array($producto ?? null) ? $producto : null;
$esMatamoscaCuadrada = $producto && strtoupper(trim((string)($producto['codigo'] ?? ''))) === 'MCUA';
$esMatamoscaMano = $producto && (strtoupper(trim((string)($producto['codigo'] ?? ''))) === 'MMA'
    || preg_match('/matamosca\s+mano/i', (string)($producto['descripcion'] ?? '')) === 1);
$combinacionesMatamosca = [
    ['cabeza' => 'Naranja', 'mango' => 'Celeste', 'gradient' => 'linear-gradient(135deg,#ff6500 0 50%,#16d4e5 50% 100%)'],
    ['cabeza' => 'Azul', 'mango' => 'Naranja', 'gradient' => 'linear-gradient(135deg,#064de7 0 50%,#ff6500 50% 100%)'],
    ['cabeza' => 'Fucsia', 'mango' => 'Verde', 'gradient' => 'linear-gradient(135deg,#f00079 0 50%,#10c93b 50% 100%)'],
    ['cabeza' => 'Amarillo', 'mango' => 'Rojo', 'gradient' => 'linear-gradient(135deg,#ffe400 0 50%,#ed1c24 50% 100%)'],
];
$caracteristicas = $producto['caracteristicas'] ?? [];
$imagenes = [];
if (!empty($producto['imagen_url'])) $imagenes[] = (string)$producto['imagen_url'];
$rawImages = $caracteristicas['imagenes'] ?? $caracteristicas['IMAGENES'] ?? $caracteristicas['images'] ?? $caracteristicas['fotos'] ?? [];
if (is_string($rawImages)) $rawImages = [$rawImages];
if (is_array($rawImages)) {
    foreach ($rawImages as $image) {
        if (is_array($image)) $image = $image['url'] ?? $image['imagen_url'] ?? $image['img_ruta'] ?? $image['src'] ?? '';
        if (is_string($image) && trim($image) !== '' && !in_array(trim($image), $imagenes, true)) $imagenes[] = trim($image);
    }
}
if ($esMatamoscaMano) $imagenes = ['img/matamosca-mano-combinaciones.png'];
$filas = [];
$obtenerCampo = static function (array $datos, array $nombres) {
    foreach ($datos as $clave => $valor) {
        if (in_array(strtolower((string)$clave), $nombres, true)) return $valor;
    }
    return null;
};
$recorrer = static function (array $datos, string $prefijo = '') use (&$recorrer, &$filas, $obtenerCampo): void {
    foreach ($datos as $clave => $valor) {
        if (in_array(strtolower((string)$clave), ['version', 'destacado', 'colores', 'colores_disponibles', 'imagenes', 'images', 'fotos'], true)) continue;
        $claveNormalizada = strtolower((string)$clave);
        $nombre = trim($prefijo . (string)$clave, ' ·');
        if (is_array($valor)) {
            if ($valor === [] || array_keys($valor) === range(0, count($valor) - 1)) {
                $valoresSimples = array_filter($valor, static fn($item) => is_scalar($item));
                if (count($valoresSimples) === count($valor)) {
                    $lista = implode(', ', array_map('strval', $valoresSimples));
                    if ($lista !== '') $filas[] = [$nombre, $lista];
                    continue;
                }
        $contenedor = in_array($claveNormalizada, ['caracteristicas', 'features', 'atributos', 'detalles', 'especificaciones_catalogo'], true) ? $prefijo : $nombre . ' · ';
                foreach ($valor as $indice => $elemento) {
                    if (is_scalar($elemento)) {
                        $filas[] = [trim($contenedor . (is_int($indice) ? '' : (string)$indice), ' ·'), (string)$elemento];
                        continue;
                    }
                    if (!is_array($elemento)) continue;
                    $etiqueta = $obtenerCampo($elemento, ['nombre', 'name', 'caracteristica', 'atributo', 'campo', 'key', 'clave']);
                    $dato = $obtenerCampo($elemento, ['valor', 'value', 'contenido', 'description', 'descripcion']);
                    if ($etiqueta !== null && is_scalar($etiqueta) && $dato !== null && is_scalar($dato)) {
                        $filas[] = [trim($contenedor . (string)$etiqueta, ' ·'), (string)$dato];
                    } else {
                        $recorrer($elemento, $contenedor);
                    }
                }
            } else {
                $contenedor = in_array($claveNormalizada, ['caracteristicas', 'features', 'atributos', 'detalles', 'especificaciones_catalogo'], true) ? $prefijo : $nombre . ' · ';
                $etiqueta = $obtenerCampo($valor, ['nombre', 'name', 'caracteristica', 'atributo', 'campo', 'key', 'clave']);
                $dato = $obtenerCampo($valor, ['valor', 'value', 'contenido', 'description', 'descripcion']);
                if ($etiqueta !== null && is_scalar($etiqueta) && $dato !== null && is_scalar($dato)) {
                    $filas[] = [trim($contenedor . (string)$etiqueta, ' ·'), (string)$dato];
                } else {
                    $recorrer($valor, $contenedor);
                }
            }
        } elseif (is_scalar($valor) && trim((string)$valor) !== '') {
            $filas[] = [$nombre, (string)$valor];
        }
    }
};
$caracteristicasParaTabla = $esMatamoscaCuadrada
    ? ['caracteristicas' => ($caracteristicas['caracteristicas'] ?? [])]
    : $caracteristicas;
$recorrer($caracteristicasParaTabla);
$presentacionVenta = trim((string)($producto['presentacion_venta'] ?? ''));
if ($presentacionVenta !== '') {
    $cantidadVenta = '';
    foreach ($filas as [$nombre, $valor]) {
        $nombreNormalizado = strtr(strtolower((string)$nombre), ['á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u']);
        if (trim($nombreNormalizado) === 'cantidad de venta') {
            $cantidadVenta = trim((string)$valor);
            break;
        }
    }
    if ($cantidadVenta !== '' && preg_match('/(?:\\bx\\b|×|\\bpor\\b)\\s*(\\d+)\\s*(.+)$/iu', $cantidadVenta, $coincidencias)) {
        $presentacionVenta = 'Paquete de ' . $coincidencias[1] . ' ' . trim($coincidencias[2]);
    }
    $filas = array_values(array_filter($filas, static function ($fila): bool {
        $nombre = strtr(strtolower((string)($fila[0] ?? '')), ['á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u']);
        return !in_array(trim($nombre), ['presentacion', 'presentacion de venta', 'cantidad de venta'], true);
    }));
    $filas[] = ['Presentación de venta', $presentacionVenta];
}
$colores = $esMatamoscaMano ? [] : ($producto['colores'] ?? []);
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $producto ? $e($producto['descripcion']) . ' | Plásticos Chepito' : 'Producto no encontrado | Plásticos Chepito' ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,800&family=Hanken+Grotesk:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    :root{--navy:#123875;--red:#ed1c24;--ink:#14213d;--muted:#5b6785;--line:#dde3f0;--bg:#f4f6fb;--display:'Bricolage Grotesque',system-ui,sans-serif;--body:'Hanken Grotesk',system-ui,sans-serif}
    *{box-sizing:border-box}body{margin:0;background:var(--bg);color:var(--ink);font:16px/1.6 var(--body)}a{color:inherit}.top{padding:15px clamp(18px,5vw,64px);background:var(--navy);color:#fff;border-bottom:3px solid var(--red)}.logo{font:800 1.2rem var(--display);text-decoration:none}.logo b{color:var(--red)}.wrap{width:min(1240px,calc(100% - 32px));margin:42px auto 80px}.back{display:inline-flex;margin-bottom:20px;color:var(--navy);font-weight:600;text-decoration:none}.back:hover{color:var(--red);text-decoration:underline}.card{display:grid;grid-template-columns:minmax(0,.95fr) minmax(0,1.05fr);overflow:hidden;border:1px solid var(--line);border-top:4px solid var(--red);border-radius:28px;background:#fff;box-shadow:0 22px 60px -42px #14213d}.gallery{display:grid;place-items:center;min-height:500px;padding:clamp(24px,4vw,52px);background:radial-gradient(ellipse at 82% 18%,rgba(237,28,36,.2) 0%,transparent 36%),radial-gradient(ellipse at 50% 38%,#3b62c4 0%,#20469f 58%,#12316f 100%)}.gallery.bicolor{background:radial-gradient(ellipse at 82% 16%,rgba(237,28,36,.22) 0%,transparent 38%),radial-gradient(ellipse at 50% 42%,#244ba6 0%,#12316f 72%,#0a245c 100%)}.gallery img{display:block;width:100%;height:min(64vh,520px);min-height:360px;object-fit:contain}.gallery.bicolor img{mix-blend-mode:screen}.info{padding:clamp(28px,4vw,52px)}.eyebrow{color:var(--red);font-size:.8rem;font-weight:700;letter-spacing:.14em;text-transform:uppercase}.title{max-width:22ch;margin:10px 0 8px;font:800 clamp(2rem,3vw,2.75rem)/1.08 var(--display);letter-spacing:-.045em;text-wrap:balance}.code{color:var(--muted)}h2{margin:32px 0 12px;font:700 1.2rem var(--display)}h2::after{content:"";display:block;width:42px;height:3px;margin-top:8px;border-radius:4px;background:var(--red)}.colors{display:flex;flex-wrap:wrap;gap:10px}.color{display:flex;align-items:center;gap:7px;padding:5px 10px 5px 6px;border:1px solid var(--line);border-radius:999px;color:var(--muted);font-size:.9rem}.color i{width:20px;height:20px;border:1px solid #ccd4e4;border-radius:50%;background:var(--color,#eee)}.specs{width:100%;border-collapse:collapse}.specs th,.specs td{padding:12px;border:1px solid var(--line);text-align:left;vertical-align:top;overflow-wrap:anywhere}.specs th{width:42%;font-weight:600}.empty{padding:48px 24px;border-radius:24px;background:#fff;text-align:center}.empty h1{font:800 2rem var(--display)}.empty p{margin:12px 0 22px;color:var(--muted)}.button{display:inline-flex;padding:11px 18px;border-radius:999px;background:var(--red);color:#fff;font-weight:600;text-decoration:none}
    @media(max-width:720px){.wrap{margin:24px auto 48px}.card{grid-template-columns:1fr;border-radius:22px}.gallery{min-height:300px;padding:20px}.gallery img{height:min(72vw,360px)}.info{padding:26px 22px 30px}.title{font-size:2rem}.specs th,.specs td{padding:10px;font-size:.92rem}}
    .whatsapp-float{position:fixed;right:24px;bottom:calc(24px + env(safe-area-inset-bottom,0px));z-index:50;display:grid;place-items:center;width:64px;height:64px;border:3px solid #fff;border-radius:50%;background:#20c968;color:#fff;box-shadow:0 12px 32px rgba(9,40,30,.3);text-decoration:none;transition:transform .2s ease,box-shadow .2s ease}.whatsapp-float:hover{transform:translateY(-3px) scale(1.04);box-shadow:0 16px 38px rgba(9,40,30,.4)}.whatsapp-float svg{width:34px;height:34px;fill:currentColor}.whatsapp-float span{position:absolute;right:74px;padding:7px 12px;border-radius:8px;background:var(--navy);color:#fff;font-size:.82rem;font-weight:600;white-space:nowrap;opacity:0;visibility:hidden;transition:opacity .2s}.whatsapp-float:hover span,.whatsapp-float:focus-visible span{opacity:1;visibility:visible}
    @media(max-width:720px){.whatsapp-float{right:17px;bottom:calc(18px + env(safe-area-inset-bottom,0px));width:58px;height:58px}.whatsapp-float svg{width:31px;height:31px}}
    .top{position:fixed;inset:0 0 auto;z-index:20;display:flex;align-items:center;justify-content:space-between;padding:16px clamp(16px,4vw,48px);background:rgba(18,48,142,.84);backdrop-filter:blur(22px) saturate(165%);-webkit-backdrop-filter:blur(22px) saturate(165%);color:#fff;border-bottom:3px solid var(--red)}
    .logo{font-size:1.25rem;letter-spacing:-.04em}.top nav{display:flex;gap:clamp(12px,3vw,32px);font-weight:500;font-size:.95rem}.top nav a{padding:8px 13px;border-radius:999px;text-decoration:none;opacity:.9;transition:background .25s ease,opacity .25s ease,transform .25s ease}.top nav a:hover{background:var(--red);opacity:1;transform:translateY(-1px)}
    .wrap{margin:110px auto 80px;scroll-margin-top:88px}
    footer{position:relative;background:var(--navy);color:#c3cee9;padding:40px clamp(20px,6vw,80px) 66px;display:flex;flex-wrap:wrap;gap:16px;justify-content:space-between;font-size:.92rem}.footer-brand{display:grid;gap:3px}.footer-credit{position:absolute;left:50%;bottom:14px;transform:translateX(-50%);font-size:.82rem;color:#9eacc9;white-space:nowrap}.footer-social{display:flex;align-items:center;gap:14px}.footer-social-label{font-size:.8rem;color:#9eacc9;text-transform:uppercase;letter-spacing:.12em}.social-links{display:flex;flex-wrap:wrap;gap:10px}.social-link{display:inline-flex;align-items:center;gap:10px;padding:10px 15px;border:1px solid rgba(255,255,255,.14);border-radius:999px;background:rgba(255,255,255,.06);color:#fff;text-decoration:none;transition:transform .25s ease,background .25s ease,border-color .25s ease}.social-link:hover{transform:translateY(-2px);background:rgba(255,255,255,.12);border-color:rgba(255,255,255,.28)}.social-link svg{width:19px;height:19px;fill:currentColor}
    @media(max-width:640px){.top nav a:nth-child(3){display:none}}
    @media(max-width:720px){.wrap{margin:96px auto 48px}.footer-social{align-items:flex-start;flex-direction:column;gap:8px}}
  </style>
  <link rel="stylesheet" href="assets/site-chrome.css">
</head>
<body>
  <?php $esProducto = true; require __DIR__ . '/../assets/header.php'; ?>
  <main class="wrap">
    <a class="back" href="index.php#fabricamos">← Volver al catálogo</a>
    <?php if (!$producto): ?>
      <section class="empty"><h1>No encontramos este producto</h1><p>Puede que ya no esté disponible en el catálogo.</p><a class="button" href="index.php#fabricamos">Ver productos</a></section>
    <?php else: ?>
      <article class="card">
        <div class="gallery<?= $esMatamoscaMano ? ' bicolor' : '' ?>">
          <?php if ($imagenes): ?><img src="<?= $e($imagenes[0]) ?>" alt="<?= $e($producto['descripcion']) ?>" fetchpriority="high"><?php else: ?><p>Imagen próximamente</p><?php endif; ?>
        </div>
        <div class="info">
          <span class="eyebrow">Plásticos Chepito</span>
          <h1 class="title"><?= $e($producto['descripcion']) ?></h1>
          <p class="code">Código: <?= $e($producto['codigo']) ?></p>
          <?php if ($esMatamoscaMano): ?>
            <h2>Combinaciones de color</h2>
            <div class="colors">
              <?php foreach ($combinacionesMatamosca as $combinacion): ?>
                <span class="color"><i style="--color:<?= $e($combinacion['gradient']) ?>"></i>Cabeza <?= $e($combinacion['cabeza']) ?> · Mango <?= $e($combinacion['mango']) ?></span>
              <?php endforeach; ?>
            </div>
          <?php elseif ($colores): ?>
            <h2>Colores disponibles</h2>
            <div class="colors">
              <?php foreach ($colores as $color): ?>
                <?php $rgb = $color['rgb'] ?? ''; $validRgb = is_string($rgb) && preg_match('/^(#[0-9a-f]{3,8}|[a-z]{3,20})$/i', $rgb); ?>
                <span class="color"><i style="--color:<?= $validRgb ? $e($rgb) : '#eee' ?>"></i><?= $e($color['nombre'] ?? '') ?></span>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
          <?php if ($filas): ?>
            <h2>Detalles del producto</h2>
            <table class="specs"><tbody>
              <?php foreach ($filas as [$nombre, $valor]): ?><tr><th><?= $e(ucfirst(str_replace('_', ' ', $nombre))) ?></th><td><?= $e($valor) ?></td></tr><?php endforeach; ?>
            </tbody></table>
          <?php endif; ?>
        </div>
      </article>
    <?php endif; ?>
  </main>
  <?php require __DIR__ . '/../assets/footer.php'; ?>
  <a class="whatsapp-float" href="<?= $e($whatsappHref) ?>" target="_blank" rel="noopener noreferrer" aria-label="Escribir a Plásticos Chepito por WhatsApp">
    <svg viewBox="0 0 32 32" aria-hidden="true"><path d="M16 2.8A12.9 12.9 0 0 0 4.9 22.3L3.2 29l6.9-1.8A12.9 12.9 0 1 0 16 2.8Zm0 23.4c-1.9 0-3.8-.5-5.4-1.5l-.4-.2-4.1 1.1 1.1-4-.3-.4a10.5 10.5 0 1 1 9.1 5Zm5.8-7.9c-.3-.2-1.9-.9-2.2-1s-.5-.2-.7.2-.8 1-1 1.2-.4.2-.7.1a8.6 8.6 0 0 1-2.6-1.6 9.8 9.8 0 0 1-1.8-2.2c-.2-.3 0-.5.1-.6l.5-.6.3-.5c.1-.2 0-.4 0-.6s-.7-1.8-1-2.5c-.2-.6-.5-.5-.7-.5h-.6c-.2 0-.6.1-.9.4s-1.2 1.2-1.2 2.8 1.2 3.2 1.4 3.4a14 14 0 0 0 5.4 4.8c.8.4 1.4.6 1.9.7.8.3 1.5.2 2.1.1.7-.1 1.9-.8 2.2-1.5.3-.7.3-1.3.2-1.5-.1-.2-.3-.3-.6-.5Z"/></svg>
    <span>Escríbenos</span>
  </a>
</body>
</html>
