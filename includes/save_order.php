<?php
require '../reg/config.php';

if (isset($_POST['order'])) {
    $order = $_POST['order']; // This will be an array of lesson IDs

    // Create a PDO instance (or reuse existing connection)
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Loop through the order array to update lesson orders
    foreach ($order as $index => $lessonID) {
        // Update the lesson order
        $stmt = $pdo->prepare("UPDATE lesson SET lessonOrder = :order WHERE lessonID = :lessonID");
        $stmt->execute([
            'order' => $index + 1,  // Setting order starting from 1
            'lessonID' => $lessonID
        ]);
    }

    echo 'Order saved successfully';
} else {
    echo 'No order provided';
}
?>
