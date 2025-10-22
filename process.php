<?php
    $message = $_POST['message'];
    $files = scandir('messages');
    $num_files = count($files) - 2; // Subtrai 2 para ignorar . e ..
    $file = fopen("messages/message_" . ($num_files + 1) . ".txt", "w");
    fwrite($file, $message);

    fclose($file);
    header("Location: index.php");
    exit();
?>