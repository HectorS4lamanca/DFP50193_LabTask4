<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add File</title>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body><br><br><br>
    <h2>Add File</h2>
    <form method="post" action="addproductprocess.php">
        <label>File Name :</label>
        <input type="text" name="Fname" required><br><br>
    
        <label>Content :</label>
        <textarea name="content" required></textarea><br><br>
    
        <input type="submit" value="Submit">
        <input type="reset" value="Clear">

        <button class="btn" onclick="openProductList()">Open Product List</button>
    </form>

    <script>
        function openProductList() {
            window.location.href = 'productlist.php';
        }
    </script>
</body>
</html>
