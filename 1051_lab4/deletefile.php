<?php
$dir = "products";
$file = $_GET['name'];
$deletefile = "$dir/$file.txt";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['confirmDelete'])) {
        if (file_exists($deletefile)) {
            if (unlink($deletefile)) {
                echo '<script>alert("File deleted successfully!");';
                echo 'window.location.href = "index.php";</script>';
                exit();
            } else {
                echo '<script>alert("Unable to delete file!");';
                echo 'window.location.href = "index.php";</script>';
                exit();
            }
        } else {
            echo '<script>alert("File not found!");';
            echo 'window.location.href = "index.php";</script>';
            exit();
        }
    } else {
    
        echo '<script>window.location.href = "index.php";</script>';
        exit(); 
    }
}

if (file_exists($deletefile)) {
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Confirmation</title>
    <script>
        function confirmDelete() {
            var result = confirm("Are you sure you want to delete this file?");
            if (result) {
                document.getElementById("deleteForm").submit();
            } else {
                window.location.href = "index.php";
            }
        }
    </script>
</head>
<body>

<h1>Are you sure you want to delete this file?</h1>
<form id="deleteForm" method="post">
    <button type="submit" name="confirmDelete">Yes, Delete</button>
    <button type="button" onclick="window.location.href='index.php'">No, Cancel</button>
</form>

</body>
</html>
<?php
} else {
    echo '<script>alert("File not found!");';
    echo 'window.location.href = "index.php";</script>';
}
?>
