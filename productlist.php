<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product List</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body><br><br>

    <div class="form-container">
        <h2>Product List</h2>
        <?php
        $dir = "productlist";

        if (is_dir($dir)) {

            if ($rd = opendir($dir)) {
                echo '<br>';
                echo '<table>';
                echo '<tr><th>Filename</th><th>View</th><th>Edit</th><th>Remove</th><th>Add Product</th></tr>';
                while (($filename = readdir($rd)) !== false) {

                    if ($filename != '.' && $filename != '..') {
                        echo "<tr>
                                <td><a href='$dir/$filename'>$filename</a></td>
                                <td><a href='viewproduct.php?name=$dir/$filename'>View</a></td>
                                <td><a href='editproduct.php?name=$dir/$filename'>Edit</a></td>
                                <td><a href='removeproduct.php?name=$dir/$filename'>Remove</a></td>
                                <td><a href='addproduct.php?name=$dir/$filename'>Add Product</a></td>
                            </tr>";
                    }
                }
                echo '</table>';
                closedir($rd);
            }
        }
        ?>
    </div>
</body>
</html>
