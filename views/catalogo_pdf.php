<?php
declare(strict_types=1);

$e = static fn($value): string => htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$limpiarEtiqueta = static function (string $label): string {
    $label = preg_replace('/^caracter[ií]sticas\s*(?:[·:.-]\s*)?/iu', '', trim($label));
    $label = preg_replace('/\s+/u', ' ', (string)$label);
    return trim((string)$label);
};
$detalles = static function (array $source, string $prefix = '') use (&$detalles, $limpiarEtiqueta): array {
    $rows = [];
    foreach ($source as $key => $value) {
        $name = trim((string)$key);
        $normalized = strtolower($name);
        if (in_array($normalized, ['version', 'destacado', 'colores', 'colores_disponibles', 'imagenes', 'images', 'fotos'], true)) continue;
        $label = trim($prefix . preg_replace('/[_-]+/', ' ', $name));
        if (is_array($value)) {
            if (array_is_list($value)) {
                $scalar = [];
                foreach ($value as $item) {
                    if (is_array($item)) {
                        $featureName = trim((string)($item['nombre'] ?? $item['name'] ?? ''));
                        $featureValue = $item['valor'] ?? $item['value'] ?? null;
                        if ($featureName !== '' && is_scalar($featureValue) && trim((string)$featureValue) !== '') {
                            $container = in_array($normalized, ['caracteristicas', 'features', 'atributos', 'detalles', 'especificaciones_catalogo'], true)
                                ? $prefix : $label . ' · ';
                            $rows[] = [$container . $featureName, (string)$featureValue];
                        }
                    } elseif (is_scalar($item) && trim((string)$item) !== '') {
                        $scalar[] = (string)$item;
                    }
                }
                if ($scalar) $rows[] = [$label, implode(', ', $scalar)];
            } else {
                $group = in_array($normalized, ['caracteristicas', 'features', 'atributos', 'detalles', 'especificaciones_catalogo'], true)
                    ? $prefix : $label . ' · ';
                $rows = array_merge($rows, $detalles($value, $group));
            }
        } elseif (is_scalar($value) && trim((string)$value) !== '') {
            $rows[] = [$label, (string)$value];
        }
    }
    foreach ($rows as &$row) $row[0] = $limpiarEtiqueta((string)$row[0]);
    unset($row);
    return array_values(array_filter($rows, static fn($row) => $row[0] !== ''));
};
$fechaCatalogo = date('d/m/Y');
?>
<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<style>
@page { margin: 24mm 15mm 20mm; }
body { font-family: DejaVu Sans, sans-serif; color: #14213d; font-size: 9pt; line-height: 1.45; }
header { position: fixed; top: -17mm; left: 0; right: 0; height: 13mm; border-bottom: 2px solid #ed1c24; color: #123875; }
.brand { font-size: 16pt; font-weight: bold; } .brand em { color: #ed1c24; font-style: normal; }
.tagline { float: right; color: #64718d; font-size: 8pt; margin-top: 5mm; }
footer { position: fixed; bottom: -13mm; left: 0; right: 0; border-top: 1px solid #dce3ef; padding-top: 3mm; color: #64718d; font-size: 8pt; text-align: center; }
.cover { background: #123875; color: white; padding: 12mm; margin-bottom: 9mm; border-bottom: 4px solid #ed1c24; }
.cover h1 { font-size: 23pt; margin: 0 0 2mm; } .cover p { color: #d8e3f8; margin: 0; }
.product { border: 1px solid #dce3ef; border-top: 3px solid #ed1c24; border-radius: 8px; padding: 7mm; margin: 0 0 7mm; page-break-inside: avoid; }
.product-head { display: block; width: 100%; margin-bottom: 4mm; }
.product-copy { display: block; width: 100%; }
.product-image { display: block; width: 100%; height: 34mm; margin: 0 auto 4mm; text-align: center; }
.product h2 { color: #123875; font-size: 15pt; margin: 0 0 1mm; }
.code { color: #687692; font-size: 8pt; margin: 0 0 4mm; }
.photo { display: inline-block; width: 34mm; height: 32mm; object-fit: contain; }
.colors { margin: 0 0 3mm; color: #33415f; line-height: 1.8; } .dot { display: inline-block; width: 3mm; height: 3mm; border: 1px solid #cbd5e1; border-radius: 50%; margin-right: 1mm; }
table { width: 100%; border-collapse: collapse; margin-top: 2mm; }
th, td { border: 1px solid #dce3ef; padding: 2mm 2.5mm; text-align: left; vertical-align: top; }
th { width: 34%; background: #f2f5fb; color: #123875; font-size: 8pt; }
.empty { color: #687692; font-style: italic; }
</style>
</head>
<body>
<header><span class="brand">Plásticos <em>Chepito</em></span><span class="tagline">Productos plásticos · Fabricación peruana</span></header>
<footer>Plásticos Chepito · Catálogo de productos · <?= $e($fechaCatalogo) ?> · Desarrollado por CAPTAIN</footer>
<section class="cover"><h1>Nuestro catálogo</h1><p>Productos plásticos para el hogar y tu negocio, directo de fábrica.</p></section>
<?php foreach ($productos as $producto):
    $caracteristicas = is_array($producto['caracteristicas'] ?? null) ? $producto['caracteristicas'] : [];
    $image = trim((string)($producto['imagen_url'] ?? ''));
    if ($image === '') {
        $extraImages = $caracteristicas['imagenes'] ?? $caracteristicas['IMAGENES'] ?? $caracteristicas['images'] ?? $caracteristicas['fotos'] ?? [];
        if (is_array($extraImages) && $extraImages) {
            $firstImage = reset($extraImages);
            $image = is_array($firstImage) ? trim((string)($firstImage['url'] ?? $firstImage['imagen_url'] ?? '')) : trim((string)$firstImage);
        }
    }
    if (preg_match('~^img/[A-Za-z0-9_.-]+(?:/[A-Za-z0-9_.-]+)*$~i', $image)) {
        $localImage = realpath(__DIR__ . '/../' . $image);
        $image = $localImage && str_starts_with($localImage, realpath(__DIR__ . '/..') . DIRECTORY_SEPARATOR)
            ? 'file://' . $localImage : '';
    } elseif (preg_match('~^https://res\.cloudinary\.com/([A-Za-z0-9_-]+)/image/upload/(.*)$~i', $image, $cloudinary)) {
        // Ask Cloudinary for a smaller JPEG optimized for print, reducing PDF
        // render time and the final document size without altering source media.
        $image = 'https://res.cloudinary.com/' . $cloudinary[1] . '/image/upload/f_jpg,q_auto,w_640/' . ltrim($cloudinary[2], '/');
    } else {
        $image = '';
    }
    $rows = $detalles($caracteristicas);
    $presentacionOriginal = trim((string)($producto['presentacion_venta'] ?? ''));
    $presentacion = $presentacionOriginal;
    if ($presentacion !== '') {
        // Production stores short unit labels (e.g. PAQUETE X24). Prefer the
        // descriptive sales quantity already entered in product features.
        if (preg_match('/^PAQUETE\s*X\s*(\d+)$/iu', $presentacion, $match)) {
            foreach ($rows as $index => [$label, $value]) {
                if (mb_strtolower(trim((string)$label), 'UTF-8') === 'cantidad de venta'
                    && preg_match('/(?:paq(?:uete)?\.?\s*x\s*|x\s*)(\d+)\s*(bolsas?)/iu', (string)$value, $saleMatch)) {
                    $presentacion = 'Paquete de ' . $saleMatch[1] . ' ' . mb_strtolower($saleMatch[2], 'UTF-8');
                    // The web ficha already shows the sales description; avoid
                    // displaying the same concept twice in the PDF.
                    unset($rows[$index]);
                    break;
                }
            }
            if ($presentacion === $presentacionOriginal) {
                $presentacion = 'Paquete de ' . $match[1];
            }
        }
        $rows[] = ['Presentación de venta', $presentacion];
    }
    $colors = is_array($producto['colores'] ?? null) ? $producto['colores'] : [];
?>
<article class="product">
  <div class="product-head">
    <?php if ($image !== ''): ?><div class="product-image"><img class="photo" src="<?= $e($image) ?>" alt=""></div><?php endif; ?>
    <div class="product-copy">
      <h2><?= $e($producto['descripcion'] ?? 'Producto') ?></h2>
      <p class="code">Código: <?= $e($producto['codigo'] ?? '') ?></p>
    </div>
  </div>
  <?php if ($colors): ?><p class="colors"><strong>Colores:</strong>
    <?php foreach ($colors as $color): $rgb = (string)($color['rgb'] ?? '#dce3ef'); if (!preg_match('/^#[0-9a-f]{3}(?:[0-9a-f]{3})?$/i', $rgb)) $rgb = '#dce3ef'; ?>
      <span class="dot" style="background-color:<?= $e($rgb) ?>"></span><?= $e($color['nombre'] ?? '') ?>&nbsp;&nbsp;
    <?php endforeach; ?>
  </p><?php endif; ?>
  <?php if ($rows): ?><table><tbody><?php foreach ($rows as [$label, $value]): ?><tr><th><?= $e($label) ?></th><td><?= $e($value) ?></td></tr><?php endforeach; ?></tbody></table>
  <?php elseif (!$colors): ?><p class="empty">Consulta disponibilidad y presentación por mayor.</p><?php endif; ?>
</article>
<?php endforeach; ?>
</body>
</html>
