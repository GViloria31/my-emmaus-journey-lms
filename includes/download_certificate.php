<?php
require('../reg/config.php');
require '../vendor/autoload.php'; // Dompdf autoload file

use Dompdf\Dompdf;
use Dompdf\Options;

// Ensure personID and courseID are provided
if (isset($_GET['personID']) && isset($_GET['courseID'])) {
    $personID = intval($_GET['personID']);
    $courseID = intval($_GET['courseID']);

    try {
        // Database connection
        $pdo = new PDO($dsn, $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Retrieve the certificate HTML file path
        $stmt = $pdo->prepare("SELECT filePath FROM certificates WHERE personID = :personID AND courseID = :courseID");
        $stmt->bindParam(':personID', $personID, PDO::PARAM_INT);
        $stmt->bindParam(':courseID', $courseID, PDO::PARAM_INT);
        $stmt->execute();
        $certificatePath = $stmt->fetchColumn();

        if ($certificatePath && file_exists($certificatePath)) {
            // Load the HTML content
            $htmlContent = file_get_contents($certificatePath);

            // Add CSS to center the content vertically and horizontally using Flexbox
            $htmlContent = '<style>
                                body, html {
                                    margin: 0;
                                    padding: 0;
                                    height: 100%;
                                    width: 100%;
                                    display: flex;
                                    justify-content: center; /* Horizontal center */
                                    align-items: center; /* Vertical center */
                                }
                                .container {
                                    text-align: center;
                                    width: 100%;
                                    font-family: Georgia, serif;
                                    font-size: 24px;
                                }
                            </style>' . $htmlContent;

            // Set up Dompdf with landscape orientation and A4 page size
            $options = new Options();
            $options->set('isHtml5ParserEnabled', true);
            $dompdf = new Dompdf($options);
            $dompdf->setPaper('A4', 'landscape'); // A4 landscape (297 mm x 210 mm)

            $dompdf->loadHtml($htmlContent);

            // Render the PDF and output it as a download
            $dompdf->render();
            $output = $dompdf->output();

            // Set headers for file download
            header("Content-type: application/pdf");
            header("Content-Disposition: attachment; filename=certificate_{$personID}_{$courseID}.pdf");
            echo $output;
            exit;

        } else {
            echo "Certificate not found.";
        }

    } catch (PDOException $e) {
        echo 'Database Error: ' . $e->getMessage();
    }
} else {
    echo "Invalid request.";
}
?>
