<?php 
$file = $_GET['name'];
$readfile = file_get_contents($file);
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Add File</title>
        <link rel="stylesheet" href="css/styles.css">
    </head>
    <body>
    <h2>Add File</h2>
    <form method="post" action="editfileprocess.php">

    <label>File Name :</label>
    <input type="text" name="Fname" value="<?php echo $file;?>" required><br><br>

    <label>Content :</label>
    <textarea width="10px" height="50px" name="content"  required><?php echo $readfile;?></textarea><br><br>

    <input type="submit" value="Submit">
    <input type="reset" value="Clear">
    </form>
    </body>
</html>