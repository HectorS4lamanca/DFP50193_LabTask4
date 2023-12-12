<?php


if ($_SERVER["REQUEST_METHOD"] == "POST") {
  
    $itemId = $_POST["itemId"];
    $itemName = $_POST["itemName"];
    $itemType = $_POST["itemType"];
    $itemPrice = $_POST["itemPrice"];

  
    $filename = "bakery/{$itemId}.txt";

    $content = "Name: $itemName\nType: $itemType\nPrice: $itemPrice";
    file_put_contents($filename, $content);

    echo "Bakery item updated successfully.";
} else {
    echo "Invalid request method.";
}
?>
