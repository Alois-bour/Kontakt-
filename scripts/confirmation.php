<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/recu-devis.php';

header('Cache-Control: private, no-store, max-age=0');
header('X-Robots-Tag: noindex');
header('Referrer-Policy: no-referrer');
$reference = ($_SERVER['REQUEST_METHOD'] ?? '') === 'GET' ? ouvrirRecu($_GET['recu'] ?? null) : null;
if ($reference === null) {
    header('Location: /devis/', true, 303);
    exit;
}
?>
