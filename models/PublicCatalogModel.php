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

    /**
     * Returns the last catalog snapshot and queries PostgreSQL only when its
     * cache expires. The cache is per Render instance and lives outside the
     * public document root.
     */
    public static function obtenerCatalogoCacheado(): array
    {
        $ttl = filter_var(getenv('CATALOG_CACHE_TTL_SECONDS') ?: '600', FILTER_VALIDATE_INT);
        $ttl = $ttl !== false ? max(60, min(3600, $ttl)) : 600;
        $cacheDir = sys_get_temp_dir() . '/chepito-public-catalog-v1';
        $cacheFile = $cacheDir . '/catalog.json';
        $lockFile = $cacheDir . '/catalog.lock';
        $now = time();

        $snapshot = self::readCatalogSnapshot($cacheFile);
        if ($snapshot !== null && $now - $snapshot['generated_at'] < $ttl) {
            return $snapshot['catalog'];
        }

        if (!is_dir($cacheDir) && !mkdir($cacheDir, 0775, true) && !is_dir($cacheDir)) {
            if ($snapshot !== null && $now - $snapshot['generated_at'] < 86400) return $snapshot['catalog'];
            throw new RuntimeException('No se pudo crear la caché del catálogo público.');
        }

        $lock = fopen($lockFile, 'c');
        if ($lock === false || !flock($lock, LOCK_EX)) {
            if ($snapshot !== null && $now - $snapshot['generated_at'] < 86400) return $snapshot['catalog'];
            throw new RuntimeException('No se pudo bloquear la actualización de la caché del catálogo.');
        }

        try {
            // Another request may have refreshed the snapshot while we waited.
            $snapshot = self::readCatalogSnapshot($cacheFile);
            $now = time();
            if ($snapshot !== null && $now - $snapshot['generated_at'] < $ttl) {
                return $snapshot['catalog'];
            }

            $catalog = (new self())->obtenerCatalogo();
            $encoded = json_encode(
                ['generated_at' => $now, 'catalog' => $catalog],
                JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR
            );
            $temporaryFile = $cacheFile . '.' . bin2hex(random_bytes(6)) . '.tmp';
            if (file_put_contents($temporaryFile, $encoded, LOCK_EX) === false || !rename($temporaryFile, $cacheFile)) {
                @unlink($temporaryFile);
                throw new RuntimeException('No se pudo guardar la caché del catálogo público.');
            }
            return $catalog;
        } catch (Throwable $e) {
            if ($snapshot !== null && time() - $snapshot['generated_at'] < 86400) {
                error_log('Usando caché anterior del catálogo por error de actualización: ' . $e->getMessage());
                return $snapshot['catalog'];
            }
            throw $e;
        } finally {
            flock($lock, LOCK_UN);
            fclose($lock);
        }
    }

    private static function readCatalogSnapshot(string $path): ?array
    {
        if (!is_file($path)) return null;
        $raw = @file_get_contents($path);
        if (!is_string($raw) || $raw === '') return null;

        try {
            $snapshot = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            return null;
        }

        if (!is_array($snapshot)
            || !isset($snapshot['generated_at'], $snapshot['catalog'])
            || !is_numeric($snapshot['generated_at'])
            || !is_array($snapshot['catalog'])) {
            return null;
        }

        return [
            'generated_at' => (int)$snapshot['generated_at'],
            'catalog' => $snapshot['catalog'],
        ];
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
