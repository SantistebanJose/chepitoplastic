<?php
declare(strict_types=1);

require_once __DIR__ . '/../controllers/bd.php';

final class PublicCatalogModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = conectar_oll_BD();
    }

    public function obtenerCatalogo(): array
    {
        $productos = $this->db->query(
            "SELECT p.id, p.codigo, p.descripcion, p.img_ruta AS imagen_url,
                    COALESCE(p.js_caracteristicas, '{}'::jsonb) AS caracteristicas,
                    NULLIF(BTRIM(uv.nombre), '') AS presentacion_venta
             FROM producto p
             LEFT JOIN unidad_medida uv
               ON uv.id = NULLIF(p.js_configuracion_empaquetado->>'se_vende_por_unidad_medida_id', '')::integer
              AND uv.deleted_at IS NULL
             WHERE p.activo IS TRUE
             ORDER BY p.descripcion"
        )->fetchAll();
        $colores = [];
        foreach ($productos as &$producto) {
            if (is_string($producto['caracteristicas'] ?? null)) {
                $producto['caracteristicas'] = json_decode($producto['caracteristicas'], true) ?: [];
            }
            if (!is_array($producto['caracteristicas'] ?? null)) $producto['caracteristicas'] = [];
            $producto['colores'] = $this->extraerColores($producto['caracteristicas']);
            $producto['presentacion_venta'] = trim((string)($producto['presentacion_venta'] ?? ''));
            foreach ($producto['colores'] as $color) {
                $key = strtolower(trim((string)($color['nombre'] ?? '')));
                if ($key !== '' && !isset($colores[$key])) $colores[$key] = $color;
            }
        }
        unset($producto);

        return ['productos' => $productos, 'colores' => array_values($colores), 'sucursales' => []];
    }

    public function obtenerProductoPorIdentificador(?int $id, ?string $codigo): ?array
    {
        if ($id !== null && $id > 0) {
            $stmt = $this->db->prepare(
                "SELECT p.id, p.codigo, p.descripcion, p.img_ruta AS imagen_url,
                        COALESCE(p.js_caracteristicas, '{}'::jsonb) AS caracteristicas,
                        NULLIF(BTRIM(uv.nombre), '') AS presentacion_venta
                 FROM producto p
                 LEFT JOIN unidad_medida uv
                   ON uv.id = NULLIF(p.js_configuracion_empaquetado->>'se_vende_por_unidad_medida_id', '')::integer
                  AND uv.deleted_at IS NULL
                 WHERE p.activo IS TRUE AND p.id = :id LIMIT 1"
            );
            $stmt->execute(['id' => $id]);
        } elseif ($codigo !== null && trim($codigo) !== '') {
            $stmt = $this->db->prepare(
                "SELECT p.id, p.codigo, p.descripcion, p.img_ruta AS imagen_url,
                        COALESCE(p.js_caracteristicas, '{}'::jsonb) AS caracteristicas,
                        NULLIF(BTRIM(uv.nombre), '') AS presentacion_venta
                 FROM producto p
                 LEFT JOIN unidad_medida uv
                   ON uv.id = NULLIF(p.js_configuracion_empaquetado->>'se_vende_por_unidad_medida_id', '')::integer
                  AND uv.deleted_at IS NULL
                 WHERE p.activo IS TRUE AND p.codigo = :codigo LIMIT 1"
            );
            $stmt->execute(['codigo' => trim($codigo)]);
        } else {
            return null;
        }

        $producto = $stmt->fetch();
        if (!$producto) return null;
        if (is_string($producto['caracteristicas'] ?? null)) {
            $producto['caracteristicas'] = json_decode($producto['caracteristicas'], true) ?: [];
        }
        if (!is_array($producto['caracteristicas'] ?? null)) $producto['caracteristicas'] = [];
        $producto['colores'] = $this->extraerColores($producto['caracteristicas']);
        $producto['presentacion_venta'] = trim((string)($producto['presentacion_venta'] ?? ''));
        return $producto;
    }

    private function extraerColores(array $caracteristicas): array
    {
        $source = $caracteristicas['colores'] ?? $caracteristicas['COLORES'] ?? $caracteristicas['colores_disponibles'] ?? [];
        if (!is_array($source)) return [];

        $colores = [];
        foreach ($source as $color) {
            if (is_string($color)) $color = ['nombre' => $color];
            if (!is_array($color)) continue;
            $nombre = trim((string)($color['nombre'] ?? $color['name'] ?? ''));
            if ($nombre === '') continue;
            $colores[] = [
                'nombre' => $nombre,
                'rgb' => $color['rgb'] ?? $color['hex'] ?? null,
                'imagen_url' => $color['imagen_url'] ?? $color['img_ruta'] ?? null,
            ];
        }
        return $colores;
    }
}
