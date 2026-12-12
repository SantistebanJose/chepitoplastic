<?php
declare(strict_types=1);

require_once __DIR__ . '/controllers/PublicController.php';
(new PublicController())->descargarCatalogoPdf();
