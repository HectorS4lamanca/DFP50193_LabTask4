<?php


if ($_SERVER["REQUEST_METHOD"] == "POST") {
 
    $itemName = $_POST["itemName"];
    $itemType = $_POST["itemType"];
    $itemPrice = $_POST["itemPrice"];


    $itemId = strtolower(str_replace(' ', '_', $itemName)) . '_' . time();


    $directory = 'bakery/';


    if (!is_dir($directory)) {
        mkdir($directory, 0755, true);
    }

    $filename = "{$directory}{$itemId}.txt";

 
    $content = "Name: $itemName\nType: $itemType\nPrice: $itemPrice";
    file_put_contents($filename, $content);
    ?>
    <script>
        alert("Bakery item added successfully");
        window.location = "index.html";
    </script>
    <?php
    echo "Bakery item added successfully.";
} else {
    echo "Invalid request method.";
}
?>
