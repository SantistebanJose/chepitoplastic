<?php
declare(strict_types=1);

require_once __DIR__ . '/../models/PublicCatalogModel.php';

final class PublicController
{
    public function inicio(): void
    {
        require __DIR__ . '/../views/home.php';
    }

    public function ficha(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: null;
        $codigo = isset($_GET['codigo']) ? trim((string)$_GET['codigo']) : null;
        try {
            $producto = (new PublicCatalogModel())->obtenerProductoPorIdentificador($id, $codigo);
            if ($producto === null) {
                http_response_code(404);
            }
        } catch (Throwable $e) {
            error_log('Error cargando ficha de producto: ' . $e->getMessage());
            http_response_code(500);
            $producto = null;
        }
        require __DIR__ . '/../views/producto.php';
    }

    public function catalogoJson(): void
    {
        ini_set('display_errors', '0');
        error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: public, max-age=300');
        header('X-Content-Type-Options: nosniff');

        try {
            $catalogo = (new PublicCatalogModel())->obtenerCatalogo();
            echo json_encode(['ok' => true] + $catalogo, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        } catch (Throwable $e) {
            error_log('Error cargando catálogo público: ' . $e->getMessage());
            http_response_code(500);
            echo json_encode(['ok' => false, 'error' => 'No se pudo cargar la información.']);
        }
    }
}
