<?php


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $itemId = $_POST["itemId"];


    $filename = "bakery/{$itemId}.txt";

    if (file_exists($filename)) {
      
        unlink($filename);
        echo "Bakery item deleted successfully.";
    } else {
        echo "Bakery item not found.";
    }
} else {
    echo "Invalid request method.";
}
?>
