<?php

$folder = 'productlist/';

$filename = $folder . $_POST['Fname'] . ".txt";

$content = $_POST['content'];

if (!is_dir($folder)) {
    mkdir($folder, 0777, true);
}

$openfile = fopen($filename, "w+");

fwrite($openfile, $content);

fclose($openfile);

header('location:productlist.php');
?>
