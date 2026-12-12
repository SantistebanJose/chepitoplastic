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

    public function descargarCatalogoPdf(): void
    {
        $errorId = bin2hex(random_bytes(4));
        ini_set('display_errors', '0');
        error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);

        try {
            $autoload = __DIR__ . '/../vendor/autoload.php';
            if (!is_file($autoload)) throw new RuntimeException('No está instalada la librería PDF.');
            require_once $autoload;

            $catalogo = (new PublicCatalogModel())->obtenerCatalogo();
            $productos = $catalogo['productos'] ?? [];
            if (!$productos) throw new RuntimeException('No hay productos activos para el catálogo.');

            ob_start();
            require __DIR__ . '/../views/catalogo_pdf.php';
            $html = (string)ob_get_clean();

            $options = new \Dompdf\Options();
            $options->set('isRemoteEnabled', true);
            $options->set('allowedRemoteHosts', ['res.cloudinary.com']);
            $options->set('chroot', realpath(__DIR__ . '/..'));
            $options->set('defaultFont', 'DejaVu Sans');
            $options->set('tempDir', '/tmp/dompdf');
            $options->set('fontDir', '/tmp/dompdf');
            $options->set('fontCache', '/tmp/dompdf');

            $pdf = new \Dompdf\Dompdf($options);
            $pdf->loadHtml($html, 'UTF-8');
            $pdf->setPaper('A4', 'portrait');
            $pdf->render();
            $pdf->stream('catalogo-plasticos-chepito.pdf', ['Attachment' => true]);
        } catch (Throwable $e) {
            if (ob_get_level() > 0) ob_end_clean();
            error_log(sprintf(
                'Error generando catálogo PDF [%s] %s: %s en %s:%d',
                $errorId,
                get_class($e),
                $e->getMessage(),
                $e->getFile(),
                $e->getLine()
            ));
            http_response_code(500);
            header('Content-Type: text/plain; charset=utf-8');
            echo 'No se pudo generar el catálogo por ahora. Referencia: ' . $errorId;
        }
    }
}
