<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
	echo '<p>Accès direct non autorisé. Soumettez le formulaire depuis <a href="index.html">index.html</a>.</p>';
	exit;
}
$autoload = __DIR__ . '/vendor/autoload.php';
if (!file_exists($autoload)) {
	echo '<p>Erreur: dépendances manquantes. Exécutez <code>composer install</code> dans le répertoire du projet.</p>';
	exit;
}
require $autoload;
use Dompdf\Dompdf;
ob_start();
include __DIR__ . '/cv.php';
$html = ob_get_clean();
$pdf = new Dompdf();
$pdf->loadHtml($html);
$pdf->setPaper('A4');
$pdf->render();
$pdf->stream('cv.pdf');
?>