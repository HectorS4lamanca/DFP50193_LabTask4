<?php

$filename = $_POST['Fname'];
$content = $_POST['content'];

$openfile = fopen($filename, "w+");

fwrite($openfile, $content);

fclose($openfile);

header('location:productlist.php');
?>