<?php
require_once 'vendor/autoload.php'; // Autoload dompdf

use Dompdf\Dompdf;
use Dompdf\Options;

// Initialize Dompdf
$dompdf = new Dompdf();

// Load your HTML content (replace with your actual HTML)
$htmlContent = file_get_contents('cert.html'); // Path to your HTML file

// Load HTML to Dompdf
$dompdf->loadHtml($htmlContent);

// Set paper size to A4 landscape
$dompdf->setPaper('A4', 'landscape');

// Render PDF (first pass to calculate dimensions)
$dompdf->render();

// Output the generated PDF to the browser
$dompdf->stream('certificate.pdf', array('Attachment' => 0)); // 0 for inline view, 1 for download
?>
