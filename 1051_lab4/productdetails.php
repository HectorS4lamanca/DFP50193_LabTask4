<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Details</title>
    <link rel="stylesheet" href="css/product.css">
</head>
<body>

<div class="product-list">
    <div class="product-details">
        <h1 class="header2">Product Details</h1>
        <?php
        if (isset($_GET['filename'])) {
            $filename = "products/" . $_GET['filename'] . ".txt";
            if (file_exists($filename)) {
                $filecontent = file_get_contents($filename);

                list($bagName, $category, $color, $quantity, $price) = explode("\n", $filecontent);
                ?>
                <p><?php echo $bagName; ?></p>
                <p><?php echo $category; ?></p>
                <p><?php echo $color; ?></p>
                <p><?php echo $quantity; ?></p>
                <p><?php echo $price; ?></p>
                <?php
            } else {
                echo "Product not found";
            }
        } else {
            echo "Invalid request";
        }
        ?>
    </div>
</div>

<div class="footer">
    <p>
        <a href="index.php" class="button">Back</a>
    </p>
</div>

</body>
</html>