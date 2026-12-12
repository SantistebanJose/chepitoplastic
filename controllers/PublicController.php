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

            // Reuse the rendered PDF for one hour so repeat visitors skip the
            // database query, remote image downloads, and PDF rendering.
            $cacheDir = sys_get_temp_dir() . '/chepito-catalog-cache';
            if (!is_dir($cacheDir) && !mkdir($cacheDir, 0775, true) && !is_dir($cacheDir)) {
                throw new RuntimeException('No se pudo preparar la caché del catálogo.');
            }
            $catalogo = (new PublicCatalogModel())->obtenerCatalogo();
            $productos = $catalogo['productos'] ?? [];
            if (!$productos) throw new RuntimeException('No hay productos activos para el catálogo.');

            $templatePath = __DIR__ . '/../views/catalogo_pdf.php';
            $templateVersion = hash_file('sha256', $templatePath);
            $dataVersion = hash('sha256', json_encode($productos, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));
            if ($templateVersion === false) throw new RuntimeException('No se pudo verificar la plantilla PDF.');
            $cacheVersion = hash('sha256', $templateVersion . $dataVersion);
            $cacheFile = $cacheDir . '/catalogo-' . $cacheVersion . '.pdf';
            $lockFile = $cacheDir . '/catalogo-' . $cacheVersion . '.lock';
            $lock = fopen($lockFile, 'c');
            if ($lock === false || !flock($lock, LOCK_EX)) {
                throw new RuntimeException('No se pudo bloquear la generación del catálogo.');
            }

            if (is_file($cacheFile) && filemtime($cacheFile) > time() - 300) {
                $this->enviarCatalogoPdf($cacheFile);
                flock($lock, LOCK_UN);
                fclose($lock);
                return;
            }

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
            $options->set('httpContext', stream_context_create([
                'http' => ['timeout' => 5, 'follow_location' => 0],
                'ssl' => ['verify_peer' => true, 'verify_peer_name' => true],
            ]));

            $pdf = new \Dompdf\Dompdf($options);
            $pdf->loadHtml($html, 'UTF-8');
            $pdf->setPaper('A4', 'portrait');
            $pdf->render();
            $tempFile = $cacheFile . '.' . bin2hex(random_bytes(4)) . '.tmp';
            if (file_put_contents($tempFile, $pdf->output(), LOCK_EX) === false || !rename($tempFile, $cacheFile)) {
                @unlink($tempFile);
                throw new RuntimeException('No se pudo guardar la caché del catálogo.');
            }
            flock($lock, LOCK_UN);
            fclose($lock);
            $this->enviarCatalogoPdf($cacheFile);
        } catch (Throwable $e) {
            if (isset($lock) && is_resource($lock)) {
                flock($lock, LOCK_UN);
                fclose($lock);
            }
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

    private function enviarCatalogoPdf(string $path): void
    {
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="catalogo-plasticos-chepito.pdf"');
        header('Content-Length: ' . filesize($path));
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
        header('X-Content-Type-Options: nosniff');
        readfile($path);
    }
}
