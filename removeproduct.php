<?php
$file = $_GET['name'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['confirm']) && $_POST['confirm'] === 'yes') {

        if (unlink($file)) {
            header('Location: productlist.php');
            exit;
        } else {
            echo "Cannot delete file";
        }
    } else {
        header('Location: productlist.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Confirmation</title>
</head>
<body>

    <h2>Are you sure you want to delete this item?</h2>
    
    <form method="post">
        <input type="submit" name="confirm" value="yes"> 
        <input type="submit" name="confirm" value="no">  
    </form>

</body>
</html>
