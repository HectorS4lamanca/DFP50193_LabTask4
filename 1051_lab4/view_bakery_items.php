<?php
if (isset($_GET["item"])) {
    $itemName = htmlspecialchars($_GET["item"]); 
    $filePath = "bakery/" . basename($itemName) . ".txt";

   
    if (file_exists($filePath) && is_readable($filePath)) {
   
        $itemDetails = file_get_contents($filePath);

 
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title><?php echo $itemName; ?></title>
        </head>
        <body>
            <h2><?php echo $itemName; ?></h2>
            <p><?php echo nl2br($itemDetails); ?></p>
        </body>
        </html>
        <?php
    } else {
        echo "Error: Item not found or cannot be accessed.";
    }
} else {
    echo "Error: Item not specified.";
}
?>
